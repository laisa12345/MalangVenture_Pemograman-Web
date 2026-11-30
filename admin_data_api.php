<?php
require_once __DIR__.'/koneksi.php';
if(session_status()!==PHP_SESSION_ACTIVE) session_start();
header('Content-Type: application/json; charset=utf-8');
if(empty($_SESSION['admin_id'])){http_response_code(401);echo json_encode(['ok'=>false,'message'=>'Silakan login admin.']);exit;}
function reply($ok,$data=null,$message=''){echo json_encode(['ok'=>$ok,'data'=>$data,'message'=>$message]);exit;}
if($_SERVER['REQUEST_METHOD']==='GET'){
 $vehicles=$koneksi->query("SELECT * FROM vehicles ORDER BY vehicle_id DESC")->fetch_all(MYSQLI_ASSOC);
 $bookings=$koneksi->query("SELECT b.*,u.full_name,u.email,u.phone,COALESCE(tp.package_name,v.vehicle_name) AS service_name FROM bookings b JOIN users u ON u.user_id=b.user_id LEFT JOIN tour_packages tp ON tp.package_id=b.package_id LEFT JOIN vehicles v ON v.vehicle_id=b.vehicle_id ORDER BY b.booking_id DESC")->fetch_all(MYSQLI_ASSOC);
 $stats=[];
 foreach(['users','tour_packages','vehicles','bookings'] as $t){$stats[$t]=(int)$koneksi->query("SELECT COUNT(*) n FROM `$t`")->fetch_assoc()['n'];}
 $stats['pending']=(int)$koneksi->query("SELECT COUNT(*) n FROM bookings WHERE booking_status='pending'")->fetch_assoc()['n'];
 $stats['revenue']=(float)$koneksi->query("SELECT COALESCE(SUM(total_price),0) n FROM bookings WHERE booking_status IN ('paid','completed')")->fetch_assoc()['n'];
 reply(true,['vehicles'=>$vehicles,'bookings'=>$bookings,'stats'=>$stats]);
}
$action=$_POST['action']??'';
try{
 if($action==='vehicle_save'){
  $id=(int)($_POST['vehicle_id']??0);$name=trim($_POST['vehicle_name']??'');$brand=trim($_POST['brand']??'');$type=trim($_POST['vehicle_type']??'');$plate=strtoupper(trim($_POST['plate_number']??''));$capacity=(int)($_POST['capacity']??0);$trans=$_POST['transmission']??'manual';$price=(float)($_POST['price_per_day']??0);$status=$_POST['vehicle_status']??'available';$desc=trim($_POST['description']??'');
  if($name===''||$type===''||$plate===''||$capacity<1||$price<=0||!in_array($status,['available','rented','maintenance','inactive'],true)||!in_array($trans,['manual','automatic'],true)){http_response_code(422);reply(false,null,'Lengkapi data kendaraan dengan benar.');}
  if($id){$s=$koneksi->prepare("UPDATE vehicles SET vehicle_name=?,brand=?,vehicle_type=?,plate_number=?,capacity=?,transmission=?,price_per_day=?,vehicle_status=?,description=? WHERE vehicle_id=?");$s->bind_param('ssssisdssi',$name,$brand,$type,$plate,$capacity,$trans,$price,$status,$desc,$id);}
  else{$s=$koneksi->prepare("INSERT INTO vehicles(vehicle_name,brand,vehicle_type,plate_number,capacity,transmission,price_per_day,vehicle_status,description) VALUES(?,?,?,?,?,?,?,?,?)");$s->bind_param('ssssisdss',$name,$brand,$type,$plate,$capacity,$trans,$price,$status,$desc);}
  $s->execute();reply(true,null,'Data armada berhasil disimpan.');
 }
 if($action==='vehicle_delete'){
  $id=(int)($_POST['vehicle_id']??0);$s=$koneksi->prepare('DELETE FROM vehicles WHERE vehicle_id=?');$s->bind_param('i',$id);$s->execute();reply(true,null,'Data armada berhasil dihapus.');
 }
 if($action==='booking_status'){
  $id=(int)($_POST['booking_id']??0);$status=$_POST['booking_status']??'';
  if(!in_array($status,['pending','confirmed','paid','in_progress','completed','cancelled'],true)){http_response_code(422);reply(false,null,'Status tidak valid.');}
  $s=$koneksi->prepare('UPDATE bookings SET booking_status=? WHERE booking_id=?');$s->bind_param('si',$status,$id);$s->execute();reply(true,null,'Status pemesanan diperbarui.');
 }
 if($action==='booking_delete'){
  $id=(int)($_POST['booking_id']??0);$s=$koneksi->prepare('DELETE FROM payments WHERE booking_id=?');$s->bind_param('i',$id);$s->execute();
  $s=$koneksi->prepare('DELETE FROM bookings WHERE booking_id=?');$s->bind_param('i',$id);$s->execute();reply(true,null,'Pemesanan dihapus.');
 }
 http_response_code(400);reply(false,null,'Aksi tidak dikenal.');
}catch(mysqli_sql_exception $e){http_response_code(409);reply(false,null,'Data gagal disimpan. Pastikan nomor polisi unik dan data tidak sedang digunakan pemesanan.');}
