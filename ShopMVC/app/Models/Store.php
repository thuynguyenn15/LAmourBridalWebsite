<?php
class Store {
 private PDO $db;
 function __construct(){ $this->db=new PDO('mysql:host=127.0.0.1;dbname=shop_mvc;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
 function products(bool $sale=false):array {return $this->db->query('SELECT * FROM products '.($sale?'WHERE old_price IS NOT NULL AND old_price > price ':'').'ORDER BY id DESC')->fetchAll();}
 function product(int $id):?array {$s=$this->db->prepare('SELECT * FROM products WHERE id=?');$s->execute([$id]);return $s->fetch()?:null;}
 function orders():array{return $this->db->query('SELECT o.*,c.name,c.phone,c.email,c.address FROM orders o JOIN customers c ON c.id=o.customer_id ORDER BY o.id DESC')->fetchAll();}
 function salesReport(string $start,string $end):array {
  $q=$this->db->prepare("SELECT o.*,c.name,c.phone FROM orders o JOIN customers c ON c.id=o.customer_id WHERE o.created_at >= ? AND o.created_at < DATE_ADD(?, INTERVAL 1 DAY) AND o.status <> 'Đã hủy' ORDER BY o.total DESC,o.id DESC");
  $q->execute([$start,$end]);return $q->fetchAll();
 }
 function topSellingProducts(string $start,string $end):array {
  $q=$this->db->prepare("SELECT p.id, p.name, SUM(oi.quantity) AS quantity_sold, SUM(oi.quantity * oi.unit_price) AS revenue FROM order_items oi JOIN orders o ON o.id=oi.order_id JOIN products p ON p.id=oi.product_id WHERE o.created_at >= ? AND o.created_at < DATE_ADD(?, INTERVAL 1 DAY) AND o.status = 'Hoàn thành' GROUP BY p.id,p.name ORDER BY quantity_sold DESC,revenue DESC,p.id ASC LIMIT 10");
  $q->execute([$start,$end]);return $q->fetchAll();
 }
 function items(int $id):array {$s=$this->db->prepare('SELECT oi.*,p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?');$s->execute([$id]);return $s->fetchAll();}
 function customers():array{return $this->db->query('SELECT c.*,COUNT(o.id) order_count,COALESCE(SUM(CASE WHEN o.status<>\'Đã hủy\' THEN o.total ELSE 0 END),0) spent FROM customers c LEFT JOIN orders o ON o.customer_id=c.id GROUP BY c.id ORDER BY c.id DESC')->fetchAll();}
 function updateStatus(int $id,string $status):void {$allowed=['Mới','Đang xử lý','Đang giao','Hoàn thành','Đã hủy'];if(!in_array($status,$allowed,true))throw new Exception('Trạng thái không hợp lệ');$s=$this->db->prepare('UPDATE orders SET status=? WHERE id=?');$s->execute([$status,$id]);}
 function adminByUsername(string $username):?array {$q=$this->db->prepare('SELECT * FROM admins WHERE username=?');$q->execute([$username]);return $q->fetch()?:null;}
 function createAdmin(string $username,string $hash):void {$q=$this->db->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$q->execute([$username,$hash]);}
 function adminCount():int {return (int)$this->db->query('SELECT COUNT(*) FROM admins')->fetchColumn();}
 function categories():array{return $this->db->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll();}
 function addCategory(string $name):void {$q=$this->db->prepare('INSERT INTO categories(name) VALUES(?)');$q->execute([$name]);}
 function addProduct(array $v):void {$q=$this->db->prepare('INSERT INTO products(name,description,price,old_price,stock,image,category_id,import_date) VALUES(?,?,?,?,?,?,?,?)');$q->execute([$v['name'],$v['description'],$v['price'],$v['old_price'],$v['stock'],$v['image'],$v['category_id'],$v['import_date']]);}
 function editProduct(int $id,array $v):void {$q=$this->db->prepare('UPDATE products SET name=?,description=?,price=?,old_price=?,stock=?,image=?,category_id=?,import_date=? WHERE id=?');$q->execute([$v['name'],$v['description'],$v['price'],$v['old_price'],$v['stock'],$v['image'],$v['category_id'],$v['import_date'],$id]);}
 function deleteProduct(int $id):void {$q=$this->db->prepare('SELECT COUNT(*) FROM order_items WHERE product_id=?');$q->execute([$id]);if($q->fetchColumn()>0)throw new Exception('Không thể xóa sản phẩm đã có trong đơn hàng. Hãy đặt tồn kho bằng 0.');$q=$this->db->prepare('DELETE FROM products WHERE id=?');$q->execute([$id]);}
 function addCustomer(array $v):void {$q=$this->db->prepare('INSERT INTO customers(name,phone,email,address) VALUES(?,?,?,?)');$q->execute([$v['name'],$v['phone'],$v['email'],$v['address']]);}
 function checkout(array $cart,array $info):int {
  $this->db->beginTransaction();try{
   $rows=[];$total=0;
   foreach($cart as $id=>$qty){$s=$this->db->prepare('SELECT * FROM products WHERE id=? FOR UPDATE');$s->execute([(int)$id]);$p=$s->fetch();if(!$p||$qty<1||$qty>$p['stock'])throw new Exception('Sản phẩm đã hết hàng hoặc số lượng không hợp lệ');$rows[]=[$p,(int)$qty];$total+=(float)$p['price']*$qty;}
   if(!$rows)throw new Exception('Giỏ hàng trống');
   $s=$this->db->prepare('INSERT INTO customers(name,phone,email,address) VALUES(?,?,?,?)');$s->execute([$info['name'],$info['phone'],$info['email'],$info['address']]);$cid=(int)$this->db->lastInsertId();
   $s=$this->db->prepare('INSERT INTO orders(customer_id,total,note) VALUES(?,?,?)');$s->execute([$cid,$total,$info['note']]);$oid=(int)$this->db->lastInsertId();
   $item=$this->db->prepare('INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES(?,?,?,?)');$stock=$this->db->prepare('UPDATE products SET stock=stock-? WHERE id=?');foreach($rows as [$p,$qty]){$item->execute([$oid,$p['id'],$qty,$p['price']]);$stock->execute([$qty,$p['id']]);}
   $this->db->commit();return $oid;
  }catch(Throwable $e){$this->db->rollBack();throw $e;}
 }
}
