<?php
echo "User List:\n";
foreach ($users as $user) {
    echo "ID: {$user['id']} | Name: {$user['name']} | Email: {$user['email']}\n";
}
