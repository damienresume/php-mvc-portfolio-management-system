<?php

// TODO: This would come from your authentication system
const CURRENT_USER_ID = 1;

// Get and validate project ID
$id = isset($_POST['id']) ? (int) $_POST['id'] : null;

// Check if ID exists and is valid
if ($id === null || $id <= 0) {
    abort(404);
}

// Get the project first to verify it exists and check ownership
$project = db()->queryOne(
    'select * from projects where id = :id',
    [':id' => $id]
); 

// Check if project exists
if (empty($project)) {
    abort(404);
}

// Authorization check: verify project ownership
authorize($project['user_id'] === CURRENT_USER_ID);    

// Perform the deletion
db()->queryOne(
    'delete from projects where id = :id',
    [':id' => $id]
);

// Redirect back to projects list
header('location: /projects');
exit();

