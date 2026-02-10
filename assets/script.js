document.addEventListener("DOMContentLoaded", () => {
  const loginModal = document.getElementById("loginModal");
  const openLogin = document.getElementById("openLogin");
  const openLoginBtn = document.getElementById("openLoginBtn");
  const closeLogin = document.getElementById("closeLogin");

  function openModal() {
    loginModal.classList.add("show");
  }

  function closeModal() {
    loginModal.classList.remove("show");
  }

  if (openLogin) openLogin.addEventListener("click", e => {
    e.preventDefault();
    openModal();
  });

  if (openLoginBtn) openLoginBtn.addEventListener("click", openModal);

  if (closeLogin) closeLogin.addEventListener("click", closeModal);

  window.addEventListener("click", e => {
    if (e.target === loginModal) closeModal();
  });
});
