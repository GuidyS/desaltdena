import { useNavigate } from "react-router-dom";
import { ArrowLeft, LockKeyhole } from "lucide-react";

const ForgotPassword = () => {
  const navigate = useNavigate();

  return (
    <main className="flex min-h-screen items-center justify-center bg-background p-4">
      <div className="glass-card w-full max-w-md rounded-3xl p-8 text-center shadow-xl">
        <LockKeyhole className="mx-auto mb-4 h-10 w-10 text-primary" aria-hidden="true" />
        <h1 className="font-heading text-2xl font-bold text-foreground">ลืมรหัสผ่าน</h1>
        <p className="mt-4 text-muted-foreground">
          ระบบรีเซ็ตรหัสผ่านยังไม่เปิดให้ใช้งาน กรุณาติดต่อผู้ดูแลระบบเพื่อขอความช่วยเหลือ
        </p>
        <button
          type="button"
          onClick={() => navigate("/")}
          className="mt-8 inline-flex items-center gap-2 rounded-xl border border-border px-4 py-2 text-foreground"
        >
          <ArrowLeft className="h-4 w-4" aria-hidden="true" />
          กลับไปหน้าเข้าสู่ระบบ
        </button>
      </div>
    </main>
  );
};

export default ForgotPassword;
