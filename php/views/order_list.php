<h1>order list</h1>
<a href="/" class ="button">Top</a>


<form action="order_list" method="get">
	<input type="date" name="cond_date" value=<?= h($cond_date)?> />
	<button type="submit">search</button>
</form>

<table>
	<thead>
		<tr>
			<th>ID</th>
			<th>order datetime</th>
			<th>staff</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($orders as $order): ?>
			<tr>
				<td><a href="/order_detail?id=<?=h($order['id'])?>"><?= h($order['id'])?></a></td>
				<td><?= h($order['order_datetime'])?></td>
				<td><?= h($order['staff'])?></td>
		</tr>
	<?php endforeach; ?>
	</tbody>
</table>	