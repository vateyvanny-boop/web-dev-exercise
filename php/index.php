<?php

require_once'controllers/menu.php';
require_once'views/_helpers.php';
require_once 'config.php';
require_once 'models/menu.php';    
require_once 'models/order.php';    

switch ($_SERVER['PATH_INFO']??$_SERVER['REQUEST_URI']){
	case'/':
	 global $pdo;
	 $stmt = $pdo->query("SELECT name FROM menus WHERE id = 1; ");
	 $test_name = $stmt->fetch(PDO::FETCH_ASSOC);
	 render('home',[]);
	 break;

	case '/home':
	 render('home',[]);
	 break;

    case '/menu_list':
     $menus = Menu::getAll();
     render('menu_list',['menus'=> $menus]);
     break;

	case '/order_list':
	 $cond_date ="";
    
	 if (!empty($_GET) && !empty($_GET['cond_date'])) {
	 	$cond_date= $_GET['cond_date'];
     }
      $orders = Order::getAll($cond_date);
      render('order_list',['orders'=> $orders, 'cond_date' => $cond_date]);
     break;

    case '/new_menu':
     render('form_menu',[]);
     break;

    case'/edit_menu':
     $old = Menu::getMenu($_GET['id']);
     render('form_menu', ['old' => $old]);
     break; 

    case '/create_menu':
     if($_SERVER['REQUEST_METHOD']==='POST') {
     	$controller=new MenuController();
     	$controller->createMenu($_POST);    
     } else {

     	echo"Bad Request";
     }
     break;

     case'/update_menu':
     if($_SERVER['REQUEST_METHOD']==='POST') {
     	$controller=new MenuController();
     	$controller->updateMenu($_POST);    
     } else {

     	echo"Bad Request";
     }
     break;

     case'/order_detail':
     $order = Order::getOrder($_GET['id']);
     render('order_detail',['order' => $order]);
     break; 

    

    default:
	 echo "Page not found";
	 break;  
}

