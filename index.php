<?php $pageTitle = 'Sign up'; require __DIR__.'/header.php'; ?>

<h2>Sign up</h2>

<form action="profile.php" method="post">
  <p>
    <label>Username:
      <input type="text" name="username" required>
    </label>
  </p>
  <p>
    <label>Email:
      <input type="email" name="email" required>
    </label>
  </p>
  <p>
    <label>Password:
      <input type="password" name="password" required>
    </label>
  </p>
  <button type="submit">Submit</button>
</form>

<?php include 'footer.php'; ?>
