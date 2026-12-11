<?php
class ShopController {
 private Store $store;
 function __construct(Store $store){$this->store=$store;}
 function handle():void {
  $page=$_GET['page']??'home';
  $adminPages=['admin','orders','order','customers','categories','product_add','customer_add','product_edit','manage_products'];
  if(in_array($page,$adminPages,true) && empty($_SESSION['admin_id'])){$this->redirect('login');}
  $error='';$success='';$cart=$_SESSION['cart']??[];
  try {
   if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??''))throw new Exception('Phiên làm việc đã hết hạn. Vui lòng thử lại.');
    $action=$_POST['action']??'';
    if($action==='add'){$id=(int)($_POST['id']??0);$p=$this->store->product($id);if(!$p)throw new Exception('Không tìm thấy sản phẩm');$qty=max(1,(int)($_POST['qty']??1));if(($cart[$id]??0)+$qty>$p['stock'])throw new Exception('Số lượng vượt quá tồn kho');$_SESSION['cart'][$id]=($cart[$id]??0)+$qty;$this->redirect('cart');}
    if($action==='buy_now'){$id=(int)($_POST['id']??0);$qty=(int)($_POST['qty']??1);$p=$this->store->product($id);if(!$p||$qty<1||$qty>(int)$p['stock'])throw new Exception('Số lượng không hợp lệ hoặc đã hết hàng');$_SESSION['buy_now']=[$id=>$qty];$this->redirect('checkout');}
    if($action==='update'){$id=(int)($_POST['id']??0);$qty=max(0,(int)($_POST['qty']??0));$p=$this->store->product($id);if(!$p||$qty>$p['stock'])throw new Exception('Số lượng không hợp lệ');if($qty===0)unset($_SESSION['cart'][$id]);else $_SESSION['cart'][$id]=$qty;$this->redirect('cart');}
    if($action==='checkout'){
      $info=[];foreach(['name','phone','email','address','note'] as $field)$info[$field]=trim($_POST[$field]??'');
      if(!$info['name']||!$info['phone']||!$info['address'])throw new Exception('Vui lòng nhập họ tên, số điện thoại và địa chỉ giao hàng');
      if($info['email']&&!filter_var($info['email'],FILTER_VALIDATE_EMAIL))throw new Exception('Địa chỉ email không hợp lệ');
      if(($_POST['mode']??'')==='buy_now'){
        $purchase=$_SESSION['buy_now']??[];if(!$purchase)throw new Exception('Phiên mua ngay đã hết hạn');
        $id=$this->store->checkout($purchase,$info);unset($_SESSION['buy_now']);
      }else{
        $chosen=array_unique(array_map('intval',(array)($_POST['selected']??[])));$purchase=[];
        foreach($chosen as $pid){if(isset($cart[$pid]))$purchase[$pid]=$cart[$pid];}
        if(!$purchase)throw new Exception('Vui lòng chọn ít nhất một sản phẩm');
        $id=$this->store->checkout($purchase,$info);
        foreach($purchase as $pid=>$qty)unset($_SESSION['cart'][$pid]);
      }
      $this->redirect('success&id='.$id);
    }
    if($action==='login'){$u=trim($_POST['username']??'');$a=$this->store->adminByUsername($u);if(!$a||!password_verify($_POST['password']??'',$a['password_hash']))throw new Exception('Tên đăng nhập hoặc mật khẩu không đúng');session_regenerate_id(true);$_SESSION['admin_id']=$a['id'];$_SESSION['admin_name']=$a['username'];$this->redirect('admin');}
    if($action==='setup') {if($this->store->adminCount()>0)throw new Exception('Đã có tài khoản quản trị');$u=trim($_POST['username']??'');$pw=$_POST['password']??'';if(strlen($u)<3||strlen($pw)<10)throw new Exception('Tên đăng nhập tối thiểu 3 ký tự, mật khẩu tối thiểu 10 ký tự');$this->store->createAdmin($u,password_hash($pw,PASSWORD_DEFAULT));$this->redirect('login');}
    if($action==='logout'){unset($_SESSION['admin_id'],$_SESSION['admin_name']);session_regenerate_id(true);$this->redirect('home');}
    if(in_array($action,['category_add','product_add','customer_add','status'],true)&&empty($_SESSION['admin_id']))throw new Exception('Cần đăng nhập quản trị');
    if($action==='category_add'){$name=trim($_POST['name']??'');if(!$name)throw new Exception('Vui lòng nhập tên danh mục');$this->store->addCategory($name);$this->redirect('categories');}
    if($action==='product_save'){
      $id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$price=(float)($_POST['price']??0);$stock=filter_var($_POST['stock']??'',FILTER_VALIDATE_INT);$cid=(int)($_POST['category_id']??0);$old=trim($_POST['old_price']??'');$image=trim($_POST['image']??'');
      if(empty($_SESSION['admin_id']))throw new Exception('Không có quyền truy cập');
      if(!$name||$price<=0||$stock===false||$stock<0||$cid<1||($old!==''&&(!is_numeric($old)||(float)$old<0)))throw new Exception('Thông tin sản phẩm không hợp lệ');
      $existing=$id>0?$this->store->product($id):null;
      if($id>0&&!$existing)throw new Exception('Không tìm thấy sản phẩm');
      if($image==='')$image=$existing['image']??'';
      if($image!=='' && !preg_match('~^uploads/products/[a-zA-Z0-9._-]+$~D',$image) && (!filter_var($image,FILTER_VALIDATE_URL)||!in_array(strtolower(parse_url($image,PHP_URL_SCHEME)??''),['http','https'],true)))throw new Exception('Đường dẫn ảnh không hợp lệ');
      $newFile=null;
      $upload=$_FILES['product_image']??null;
      if($upload && ($upload['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
        if($upload['error']!==UPLOAD_ERR_OK)throw new Exception('Tải ảnh thất bại (code '.$upload['error'].'). Check PHP upload_max_filesize setting');
        if($upload['size']>5*1024*1024)throw new Exception('Ảnh không được vượt quá 5 MB');
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
        $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
        if(!$ext || !@getimagesize($upload['tmp_name']))throw new Exception('Chỉ hỗ trợ ảnh JPG, PNG hoặc WEBP');
        $dir=__DIR__.'/../../public/uploads/products';
        if(!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir))throw new Exception('Không tạo được thư mục lưu ảnh');
        $newFile='uploads/products/'.bin2hex(random_bytes(16)).'.'.$ext;
        if(!move_uploaded_file($upload['tmp_name'],$dir.'/'.basename($newFile)))throw new Exception('Không lưu được ảnh. Kiểm tra quyền ghi thư mục');
        $image=$newFile;
      }
      $date=trim($_POST['import_date']??'');$dt=DateTimeImmutable::createFromFormat('!Y-m-d',$date);if(!$dt||$dt->format('Y-m-d')!==$date||$date>date('Y-m-d'))throw new Exception('Ngày nhập hàng không hợp lệ hoặc nằm trong tương lai');
      $v=['import_date'=>$date,'name'=>$name,'description'=>trim($_POST['description']??''),'price'=>$price,'old_price'=>$old!==''?(float)$old:null,'stock'=>$stock,'image'=>$image?:null,'category_id'=>$cid];
      try {if($id>0)$this->store->editProduct($id,$v);else $this->store->addProduct($v);}catch(Throwable $ex){if($newFile)@unlink(__DIR__.'/../../public/'.$newFile);throw $ex;}
      $this->redirect('manage_products');
    }
    if($action==='product_delete'){
      if(empty($_SESSION['admin_id']))throw new Exception('Không có quyền truy cập');
      $this->store->deleteProduct((int)($_POST['id']??0));$this->redirect('manage_products');
    }
    if($action==='customer_add'){$v=[];foreach(['name','phone','email','address'] as $k)$v[$k]=trim($_POST[$k]??'');if(!$v['name']||!$v['phone']||!$v['address']||($v['email']&&!filter_var($v['email'],FILTER_VALIDATE_EMAIL)))throw new Exception('Thông tin khách hàng không hợp lệ');$this->store->addCustomer($v);$this->redirect('customers');}
    if($action==='status'){$this->store->updateStatus((int)($_POST['id']??0),$_POST['status']??'');$this->redirect('orders');}
   }
  }catch(Throwable $e){$error=$e->getMessage();}
  $cart=$_SESSION['cart']??[];$buyNow=$_SESSION['buy_now']??[];$buyNowRows=[];$buyNowTotal=0;foreach($buyNow as $bid=>$bqty){$bp=$this->store->product((int)$bid);if($bp){$bp['qty']=$bqty;$bp['subtotal']=$bqty*$bp['price'];$buyNowRows[]=$bp;$buyNowTotal+=$bp['subtotal'];}}$products=$this->store->products($page==='sale');$cartRows=[];$total=0;
  foreach($cart as $id=>$qty){$p=$this->store->product((int)$id);if($p){$p['qty']=$qty;$p['subtotal']=$qty*$p['price'];$total+=$p['subtotal'];$cartRows[]=$p;}}
  $orders=in_array($page,['orders','customers','order'],true)?$this->store->orders():[];
  $topProducts=[];$topQuantity=0;$topRevenue=0;$reportRows=[];$reportTotal=0;$reportStart='';$reportEnd='';
  if($page==='orders' && isset($_GET['report'])) {
   $reportStart=(string)($_GET['start_date']??'');$reportEnd=(string)($_GET['end_date']??'');
   $valid=function($v){$d=DateTimeImmutable::createFromFormat('!Y-m-d',$v);return $d && $d->format('Y-m-d')===$v;};
   if(!$valid($reportStart)||!$valid($reportEnd)||$reportStart>$reportEnd){$error='Vui lòng chọn ngày bắt đầu và kết thúc hợp lệ.';}
   else {$reportRows=$this->store->salesReport($reportStart,$reportEnd);foreach($reportRows as $r)$reportTotal+=(float)$r['total'];$topProducts=$this->store->topSellingProducts($reportStart,$reportEnd);foreach($topProducts as $tp){$topQuantity+=(int)$tp['quantity_sold'];$topRevenue+=(float)$tp['revenue'];}}
  }
  $selectedProduct=$page==='detail'||$page==='product_edit'?$this->store->product((int)($_GET['id']??0)):null;
  $manageProducts=$page==='manage_products'?$this->store->products():[];
  $detail=$page==='detail'?$this->store->product((int)($_GET['id']??0)):null;
  $categories=$this->store->categories();$adminExists=$this->store->adminCount()>0;
  $customers=$page==='customers'?$this->store->customers():[];
  $orderItems=$page==='order'?$this->store->items((int)($_GET['id']??0)):[];
  require __DIR__.'/../Views/layout.php';
 }
 private function redirect(string $page):void {header('Location: index.php?page='.$page);exit;}
}
