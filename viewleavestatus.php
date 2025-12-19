<?php
header("Content-Type: application/json");
include 'db.php';

if (!isset($_POST['leave_id'])) {
    echo json_encode(['status'=>'error','message'=>'leave_id missing']);
    exit;
}

$leave_id = intval($_POST['leave_id']);

$q = $conn->prepare("SELECT * FROM leaves WHERE id=?");
$q->bind_param("i", $leave_id);
$q->execute();
$res = $q->get_result();

if ($res->num_rows == 0) {
    echo json_encode(['status'=>'error','message'=>'Leave not found']);
    exit;
}

echo json_encode([
    'status'=>'success',
    'data'=>$res->fetch_assoc()
]);
?>
