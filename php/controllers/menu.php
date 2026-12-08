<?php
require_once __DIR__ .'/../models/menu_category.php';
require_once __DIR__ .'/../models/menu.php';

class MenuController {
	public $id;
	public $menu_name;
	public $category;
	public $price;
	public $errors;

	public function createMenu($date) {
		$this->setAttribute($date);

		$this->validate();
		if(!empty($this->errors)) {
			$this->showNewForm($this->errors,$date);
			return;
		}

		if (!Menu::create($this->menu_name,$this->category,$this->price)) {
			$this->showNewForm(["Creation faild."], $date);
			return;
		}

		$menus = Menu::getAll();
		$message = "Created successfully!";
		render('menu_list',['menus' => $menus,'message' => $message]);
	}

	public function updateMenu($date) {
		$this->setAttribute($date);

		$this->validate();
		if(!empty($this->errors)) {
			$this->showNewForm($this->errors,$date);
			return;
		}

		if (!Menu::update($this->menu_name,$this->category,$this->price,$this->id)) {
			$this->showNewForm(["update faild."], $date);
			return;
		}

		$menus = Menu::getAll();
		$message = "updated successfully!";
		render('menu_list',['menus' =>$menus, 'message' => $message]);
	}

	private function setAttribute($data) {
		if (!empty($data['id'])) {
			$this->id = htmlspecialchars($data['id']);
			
		}
		$this->menu_name = htmlspecialchars($data['menu_name']??'');
		$this->category = htmlspecialchars($data['category']?? '');
		$this->price = htmlspecialchars($data['price']?? '');	
	}
	private function validate() {
		if (empty($this->menu_name)) {
			$this->errors[] = "Menu Name is requied.";
		} elseif(strlen($this->menu_name)>30) {
			$this->errors[] = "Menu Name must be under 30 charaters. ";
		}

		if (empty($this->category)) {
			$this->errors[] = "category is required.";
		} elseif (!is_numeric($this->category)) {
			$this->errors[] = "category is invalid.";
		} elseif(!MenuCategory::tryfrom($this->category)) {
			$this->errors[]= "category is invalid.";
		}

		if (empty($this->price)) {
			$this->errors[] = "price is required.";
		} elseif (!is_numeric($this->price)) {
			$this->errors[] = "price is invalid.";
		}
	}

	private function showNewForm($errors,$old) {
		render('form_menu', ['errors' => $errors, 'old' =>$old]);
	}
}