const GUEST_KEY = "guestMode";

export const isGuest = () =>
  localStorage.getItem(GUEST_KEY) === "true" && !localStorage.getItem("user");

export const enterGuestMode = () => {
  localStorage.removeItem("user");
  localStorage.setItem(GUEST_KEY, "true");
};

export const leaveGuestMode = () => localStorage.removeItem(GUEST_KEY);
