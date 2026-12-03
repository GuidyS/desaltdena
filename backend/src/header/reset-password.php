<?php
// Password reset needs an email verification flow before it can be offered publicly.
http_response_code(501);
echo json_encode(['status' => 'error', 'message' => 'ยังไม่เปิดใช้การรีเซ็ตรหัสผ่าน กรุณาติดต่อผู้ดูแลระบบ']);
