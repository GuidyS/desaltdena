import { useNavigate } from "react-router-dom";
import PageLayout from "@/components/PageLayout";
import { isGuest, leaveGuestMode } from "@/lib/guest";

const GuestGate = ({ children }: { children: React.ReactNode }) => {
  const navigate = useNavigate();

  if (!isGuest()) return <>{children}</>;

  return (
    <PageLayout>
      <div className="glass-card mx-auto max-w-lg rounded-2xl p-8 text-center shadow-md">
        <h1 className="font-heading text-2xl font-bold text-foreground">เข้าสู่ระบบเพื่อใช้งานหน้านี้</h1>
        <p className="mt-3 text-sm text-muted-foreground">
          โหมดผู้เยี่ยมชมดูข้อมูลทั่วไปได้ แต่การบันทึกและดูข้อมูลส่วนตัวต้องใช้บัญชีผู้ใช้
        </p>
        <div className="mt-6 flex flex-wrap justify-center gap-3">
          <button className="rounded-xl gradient-btn px-5 py-3 font-semibold text-primary-foreground" onClick={() => {
            leaveGuestMode();
            navigate("/");
          }}>
            เข้าสู่ระบบ
          </button>
          <button className="rounded-xl border border-border px-5 py-3 font-semibold text-foreground" onClick={() => navigate("/dashboard")}>
            กลับหน้าหลัก
          </button>
        </div>
      </div>
    </PageLayout>
  );
};

export default GuestGate;
