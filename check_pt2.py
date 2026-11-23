import urllib.request,urllib.parse,urllib.error,re,sys,json
from http.cookiejar import CookieJar

base=sys.argv[1].rstrip('/')+'/'
client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(CookieJar()))
checks=[]
def req(path='',data=None,status=200):
 url=base+path
 try:
  with client.open(url,data=urllib.parse.urlencode(data).encode() if data is not None else None,timeout=25) as r: result=(r.status,r.read().decode('utf-8', 'replace'),r.url)
 except urllib.error.HTTPError as e:result=(e.code,e.read().decode('utf-8', 'replace'),e.url)
 assert result[0]==status,(path,result[0],result[1][:250])
 assert not re.search(r'(Fatal error|Warning:|Parse error)',result[1]),path
 return result
for path,marker in [('', 'Uiflow'),('productcontroller/index','Dashboard UI Kit'),('customercontroller/index','Ahmad Faizal'),('staffcontroller/index','Daniel Wong'),('ordercontroller/index','Order List'),('orderdetailcontroller/index/10','Grand Total'),('ordercontroller/invoice/10','Sales Invoice')]:
 assert marker in req(path)[1],path
 checks.append('GET '+path)
for name in re.findall(r'/images/([^"<>]+)',req('productcontroller/index')[1]):req('images/'+name)
checks.append('20 image links')
customer={'customer_num':'PT2_TEST_C','customer_name':'PT2 Customer','customer_gender':'Male','customer_phone':'0123456789','register_date':'2026-11-19'}
staff={'staff_num':'PT2_TEST_S','staff_name':'PT2 Staff','staff_phone':'0123456789','staff_email':'pt2@example.com'}
product={'product_num':'PT2_TEST_P','product_name':'PT2 Test Kit','product_price':'12.50','product_brand':'Uiflow','product_condition':'General UI Kits','product_year':'Modern','product_quantity':'100','product_image':'01-dashboard.png'}
orders=[]
try:
 for entity,data in [('customer',customer),('staff',staff),('product',product)]:
  assert list(data.values())[1] in req(entity+'controller/save',data)[1]
  edit=req(entity+'controller/edit/'+data[entity+'_num'])[1]
  assert 'original_'+entity+'_num' in edit
  req(entity+'controller/save',data,status=409)
  checks.append(entity+' create/read/edit/duplicate rejection')
 for entity,data in [('customer',customer),('staff',staff),('product',product)]:
  original=data[entity+'_num'];data[entity+'_num']+='_EDIT';data[entity+'_name']+=' Updated'
  req(entity+'controller/update',dict(data,**{'original_'+entity+'_num':original}))
  assert data[entity+'_name'] in req(entity+'controller/edit/'+data[entity+'_num'])[1]
  checks.append(entity+' update including ID')
 for _ in range(2):
  page=req('ordercontroller/save',{'order_date':'2026-11-19','staff_num':staff['staff_num'],'customer_num':customer['customer_num']})[1]
  oid=max(map(int,re.findall(r'orderdetailcontroller/index/(\d+)',page)))
  orders.append(oid)
 req('orderdetailcontroller/index/'+str(orders[0]))
 req('orderdetailcontroller/save',{'order_num':orders[0],'product_num':product['product_num'],'quantity':'3'})
 page=req('orderdetailcontroller/index/'+str(orders[0]))[1]
 assert '$37.50' in page
 did=re.search(r'orderdetailcontroller/edit/(\d+)',page)[1]
 req('orderdetailcontroller/edit/'+did)
 edited=req('orderdetailcontroller/update',{'detail_num':did,'product_num':product['product_num'],'quantity':'2'})
 assert 'Order #'+str(orders[0]) in edited[1] and '$25.00' in edited[1]
 checks.append('Teacher session flow renders the updated order')
 invoice=req('ordercontroller/invoice/'+str(orders[0]))[1]
 assert all(x in invoice for x in ['$25.00',customer['customer_name'],staff['staff_name'],product['product_name'],'window.print()'])
 checks.append('Invoice joins and totals')
 req('ordercontroller/update',{'order_num':orders[1],'order_date':'2026-11-20','staff_num':staff['staff_num'],'customer_num':customer['customer_num']})
 assert '2026-11-20' in req('ordercontroller/edit/'+str(orders[1]))[1]
 req('orderdetailcontroller/edit/'+did)
 req('orderdetailcontroller/delete/'+did)
 assert 'No products added' in req('orderdetailcontroller/index/'+str(orders[0]))[1]
 req('orderdetailcontroller/save',{'order_num':orders[0],'product_num':product['product_num'],'quantity':'1'})
 checks.append('Order and detail create/read/update/delete')
finally:
 for oid in orders:req('ordercontroller/delete/'+str(oid))
 for entity,data in [('product',product),('customer',customer),('staff',staff)]:req(entity+'controller/delete/'+data[entity+'_num'])
for entity in ['product','customer','staff']:
 assert 'PT2_TEST' not in req(entity+'controller/index')[1]
req('ordercontroller/invoice/999999',status=404)
req('productcontroller/view',status=404)
checks.append('Test records cleaned up; missing/invalid routes rejected')
print(json.dumps({'base':base,'checks':checks,'result':'PASS'},ensure_ascii=False,indent=2))
