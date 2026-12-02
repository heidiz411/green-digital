"""HTTP tests for an isolated disposable MySQL/MariaDB database.
Import greendigital.sql and users.sql, execute root index.php once, then:
python3 tests/practice.py http://127.0.0.1:8000/public/ --disposable
Do not run against a real database: this creates test members and records.
"""
import sys,json,urllib.request,urllib.parse,urllib.error,http.cookiejar,uuid,datetime,base64,csv,io
assert '--disposable' in sys.argv
BASE=sys.argv[1].rstrip('/')+'/'
checks=[]
def check(ok,label):
 assert ok,label
 checks.append(label)
class Client:
 def __init__(self):
  self.http=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
  self.csrf=self.call('session')['csrf']
 def call(self,action,data=None,status=200,raw=False,file=None,**query):
  url=BASE+'?'+urllib.parse.urlencode({'r':'/api/'+action,**query})
  headers={};body=None
  if data is not None:
   data={'_csrf':self.csrf,**data}
   if file:
    name,payload,mime=file;boundary='----PracticeMultipart';body=b''
    for k,v in data.items():body+=f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode()
    body+=f'--{boundary}\r\nContent-Disposition: form-data; name="image"; filename="{name}"\r\nContent-Type: {mime}\r\n\r\n'.encode()+payload+f'\r\n--{boundary}--\r\n'.encode()
    headers['Content-Type']='multipart/form-data; boundary='+boundary
   else:body=urllib.parse.urlencode(data).encode()
  try:
   r=self.http.open(urllib.request.Request(url,data=body,headers=headers));code=r.status;response=r.read()
  except urllib.error.HTTPError as e:code=e.code;response=e.read()
  check(code==status,f'{action}: expected {status}, got {code}: {response[:200]!r}')
  return response if raw else json.loads(response)
 def login(self,email,password='Green1234!'):return self.call('login',{'email':email,'password':password})
 def save(self,kind,**data):return self.call('save',{'kind':kind,**data})['id']
 def page(self,page,status=200):
  try:r=self.http.open(BASE+'?'+urllib.parse.urlencode({'page':page}));code=r.status;text=r.read().decode()
  except urllib.error.HTTPError as e:code=e.code;text=e.read().decode()
  check(code==status,f'page {page} HTTP {code}');return text
 def rows(self,k):return self.call('list',kind=k)['data']
uid=uuid.uuid4().hex[:8]
a=Client();s=Client();m=Client();b=Client()
check('เข้าสู่ระบบ' in m.page('home'),'home redirects anonymous to login')
m.call('list',status=401,kind='users');a.call('login',{'email':'admin@example.test','password':'Green1234!','_csrf':'wrong'},status=419)
for c,email in [(a,'admin@example.test'),(s,'staff@example.test'),(m,'student@example.test')]:check(c.login(email)['success'],'initial login')
check('เข้าสู่ระบบสำเร็จ' in a.page('home'),'home visible after login')
for page in ['practice','users','profile','types','organizations','records','contents','reports','dashboard']:a.page(page)
m.page('users',403);s.page('users',403);m.call('list',status=403,kind='users')
for asset in ['common.js','auth.js','crud.js','dashboard.js']:
 r=urllib.request.urlopen(BASE+'asset/js/'+asset);check(r.status==200,'asset '+asset)
new=b.call('register',{'email':uid+'@example.test','full_name':'นักเรียนทดสอบ','password':'Password123!','password_confirm':'Password123!'})
code=new['recovery_code'];check(len(code)==24,'recovery code')
b.login(uid+'@example.test','Password123!');user=b.call('session')['user'];ident=user['id']
b.call('profile',{'full_name':'แก้โปรไฟล์','phone':'0123456789','address':'วิทยาลัย'})
check(b.call('session')['user']['phone']=='0123456789','profile saved')
b.call('register',{'email':uid+'@example.test','full_name':'ซ้ำ','password':'Password123!','password_confirm':'Password123!'},status=409)
added=a.save('users',email='admin-made-'+uid+'@example.test',full_name='สร้างโดยผู้ดูแล',role='member',active=1,password='Green1234!')
a.save('users',id=added,email='admin-made-'+uid+'@example.test',full_name='แก้ชื่อ',role='member',active=0)
check(next(x for x in a.rows('users') if x['id']==added)['active']==0,'admin edit member')
a.call('save',{'kind':'users','id':1,'email':'admin@example.test','full_name':'admin','role':'member','active':0},status=422)
a.save('users',id=ident,email=uid+'@example.test',full_name='ทดสอบ',role='member',active=0)
b.call('list',status=401,kind='records')
a.save('users',id=ident,email=uid+'@example.test',full_name='ทดสอบ',role='member',active=1)
b.login(uid+'@example.test','Password123!')
tid=a.save('types',name='ชนิด '+uid,price=10)
oid=a.save('organizations',name='องค์กร '+uid)
a.save('types',id=tid,name='แก้ชนิด '+uid,price=12)
check(float(a.call('detail',kind='types',id=tid)['price'])==12,'type edit')
m.call('save',{'kind':'types','name':'bad','price':1},status=403)
a.call('save',{'kind':'types','name':'bad','price':-1},status=422)
today=datetime.datetime.now(datetime.timezone(datetime.timedelta(hours=7))).strftime('%Y-%m-%d')
record={'org_id':oid,'type_id':tid,'weight':2.5,'record_date':today,'note':'=SUM(1,1)'}
rid=b.save('records',**record,user_id=1,status='approved')
row=b.call('detail',kind='records',id=rid)
check(row['user_id']==ident and row['status']=='pending','owner and pending enforced')
m.call('detail',status=403,kind='records',id=rid);m.call('save',{'kind':'records','id':rid,**record},status=403);m.call('delete',{'kind':'records','id':rid},status=403)
check(b.call('dashboard')['kg']==0,'pending excluded')
s.call('review',{'id':rid,'status':'approved','review_note':'ตรวจชั่งจริง'})
row=b.call('detail',kind='records',id=rid);check(row['review_note']=='ตรวจชั่งจริง' and row['reviewer_id']==2,'review correct row')
check(float(b.call('dashboard')['kg'])==2.5 and float(b.call('dashboard')['value'])==30,'approved totals')
b.call('save',{'kind':'records','id':rid,**record},status=422);b.call('delete',{'kind':'records','id':rid},status=422)
a.save('types',id=tid,name='แก้ชนิด '+uid,price=20)
check(float(b.call('dashboard')['value'])==30,'snapshot price')
b.call('goal',{'month':today[:7],'target':50});check(float(b.call('dashboard')['target'])==50,'goal saved')
a.call('delete',{'kind':'types','id':tid},status=409)
raw=b.call('export',raw=True,kind='records')
rows=list(csv.DictReader(io.StringIO(raw.decode('utf-8-sig'))));check(len(rows)==1 and rows[0]['note'].startswith("'="),'CSV scope and formula escaping')
s.call('review',{'id':rid,'status':'pending','review_note':''})
png=base64.b64decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aP1sAAAAASUVORK5CYII=')
b.call('save',{'kind':'records','id':rid,**record},file=('image.png',png,'image/png'))
check(b.call('image',raw=True,kind='records',id=rid)==png,'image roundtrip')
m.call('image',status=403,kind='records',id=rid)
b.call('save',{'kind':'records',**record},file=('fake.php',b'<?php echo 1;','image/png'),status=422)
published=a.save('contents',title='เปิด '+uid,body='เนื้อหา',active=1)
future=a.save('contents',title='อนาคต '+uid,body='เนื้อหา',active=1,publish_at='2099-01-01T00:00')
hidden=a.save('contents',title='ซ่อน '+uid,body='เนื้อหา',active=0)
check(published in [r['id'] for r in b.rows('contents')] and future not in [r['id'] for r in b.rows('contents')],'schedule')
b.call('detail',status=404,kind='contents',id=hidden)
rep=b.save('reports',message='แจ้งปัญหา '+uid);s.call('reply',{'id':rep,'reply':'แก้แล้ว'})
check(b.call('detail',kind='reports',id=rep)['reply']=='แก้แล้ว','report reply')
m.call('detail',status=404,kind='reports',id=rep)
b.call('password',{'old_password':'Password123!','new_password':'NewPassword123!'})
r=Client();r.call('reset',{'new_password':'Reset1234!'},status=403)
r.call('recover',{'email':uid+'@example.test','recovery_code':code})
res=r.call('reset',{'new_password':'Reset1234!'});check(res['recovery_code']!=code,'rotate recovery')
r.call('reset',{'new_password':'ResetAgain123!'},status=403)
r.login(uid+'@example.test','Reset1234!');b.call('list',status=401,kind='records')
r.call('delete',{'kind':'records','id':rid});a.call('delete',{'kind':'types','id':tid});a.call('delete',{'kind':'organizations','id':oid})
for i in [published,future,hidden]:a.call('delete',{'kind':'contents','id':i})
r.call('logout',{});r.call('list',status=401,kind='records')
print(json.dumps({'result':'PASS','assertions':len(checks),'base':BASE},ensure_ascii=False))
