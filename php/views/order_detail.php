<h1>Order Detail </h1>

<dl>
	<td>Order ID</td>
	<dd><?= h($order['id']) ?></dd>
	<td>Order Datetime</td>
	<dd><?= h($order['order_at'])?></dd>
	<td>staff</td>
	<dd><?= h($order['staff'])?></dd>
	<td>menu</td>
	<dd><?= h($order['menu'])?></dd>
	<td>qty</td>
	<dd><?= h($order['qty'])?></dd>
	<td>price</td>
	<dd><?= h($order['price'])?></dd>
</dl>

<a href="order_list" class="button">Back to Order List</a>