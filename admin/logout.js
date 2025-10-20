function logout() {
  localStorage.removeItem('user_id');
  localStorage.removeItem('username');
  window.location.href = 'login.html';
}