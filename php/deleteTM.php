<?php
	// Menghapus data teman: DELETE deleteTM.php?id=1
	include_once "koneksi.php";

	$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

	if ($id > 0) {
		$query = mysqli_query($conn, "DELETE FROM teman WHERE id = '".$id."'");

		if (mysqli_affected_rows($conn) > 0) {
			header('Content-Type: application/json');
			echo json_encode(['message' => 'Data berhasil dihapus']);
		} else {
			header('HTTP/1.1 404 Not Found');
			echo json_encode(['message' => 'Data tidak ditemukan']);
		}
	} else {
		header('HTTP/1.1 400 Bad Request');
		echo json_encode(['error' => 'Invalid ID']);
	}

	mysqli_close($conn);
?>
