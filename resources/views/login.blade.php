<h1>Trang login</h1>
<form action="/check_login" method="POST">
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Login</button>
  @csrf
</form>
