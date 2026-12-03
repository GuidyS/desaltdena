# Local frontend and backend

1. Copy `.env.example` to `.env` and set both MySQL passwords.
2. Enable hardware virtualization in BIOS/UEFI and the Windows Virtual Machine Platform feature if Docker Desktop reports that WSL2 cannot start. Restart Windows after changing those settings.
3. Start Docker Desktop, then run `docker compose up --build` from this directory.
4. Open `http://localhost:5174`. The Vite server forwards `/index.php` requests to the PHP backend inside Docker.
5. Check `http://localhost:5174/index.php?page=health`. A working connection returns `{"status":"success","service":"backend"}`.

For a frontend started outside Docker with `npm run dev` in `frontend/`, the proxy uses `http://localhost:8888` by default. Set `API_PROXY_TARGET` if the backend is elsewhere. For a deployed frontend, set `VITE_API_BASE_URL` to the backend origin and set the backend's `FRONTEND_ORIGIN` to the exact frontend origin so credentialed requests are allowed.

The database tables are created from `backend/init.sql` on the first MySQL startup. They start empty; no food or medicine records are included. MySQL does not rerun this script for an existing `mysql-data` directory.
