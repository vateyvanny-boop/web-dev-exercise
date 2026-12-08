<?php

class order {
	public static function getAll($cond_date) {
		$sql_statement = <<<SQL
		  SELECT
		   orders.id AS id,
		   orders.order_at AS order_datetime,
		   staffs.name AS staff
		  FROM orders 
		  INNER JOIN staffs ON orders.staff_id = staffs.id
		SQL;

		global $pdo;
		if (!empty($cond_date)) {
			$sql_statement.=" WHERE orders.order_at >= ? AND orders.order_at<?";
			$stmt = $pdo->prepare($sql_statement);
			$cond_datetime = new datetime($cond_date . "00:00:00");
			$stmt->execute(
				array(
					$cond_datetime->format("Y-m-d H:i:s"),
					$cond_datetime->modify("+1 day")->format("Y-m-d H:i:s")
				)
			);
		}   else {
			$stmt = $pdo->query($sql_statement);
		}
		
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public static function getOrder($id) {
		$sql_statement = <<<SQL
		SELECT
		orders.id AS id,
		orders.order_at AS order_at,
		staffs.name AS staff,
		menus.name AS menu,
		orders.quantity AS qty,
		menus.price AS price
		FROM orders 
		INNER JOIN staffs ON orders.staff_id = staffs.id
		INNER JOIN menus ON orders.menu_id = menus.id
		WHERE orders.id = ?
		SQL;

        global $pdo;
		$stmt =$pdo->prepare($sql_statement);
		$stmt->execute(array($id));
		return $stmt->fetch(PDO::FETCH_ASSOC); 


	}
}