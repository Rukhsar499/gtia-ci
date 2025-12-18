<h2>All Leads</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th>
        <th>Course</th><th>Location</th><th>Date</th>
    </tr>

    <?php foreach ($leads as $lead): ?>
    <tr>
        <td><?= $lead['id'] ?></td>
        <td><?= $lead['name'] ?></td>
        <td><?= $lead['email'] ?></td>
        <td><?= $lead['phone'] ?></td>
        <td><?= $lead['course'] ?></td>
        <td><?= $lead['location'] ?></td>
        <td><?= $lead['created_at'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
