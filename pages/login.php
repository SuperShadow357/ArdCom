<script src="js/handleAuthTabs.js"></script>

<div class="auth-container">
    <h2 class="auth-title">Welcome to ArdCom</h2>
    <p class="auth-subtitle">Please log in or create an account to continue.</p>

    <div class="auth-tabs">
        <button id="tab-login" class="active" data-target="form-login">Login</button>
        <button id="tab-signup" data-target="form-signup">Sign Up</button>
    </div>

    <form id="form-login" class="auth-form active" action="connect.php" method="post">
        <input type="email" name="email" placeholder="Email" required name="email">
        <input type="password" name="password" placeholder="Password" required name="password">
        <button type="submit">Log In</button>
    </form>

    <form id="form-signup" class="auth-form" action="connect.php" method="post">
        <input type="text" name="name" placeholder="Full Name" required name="name">
        <input type="email" name="email" placeholder="Email" required name="email">
        <input type="password" name="password" placeholder="Password" required name="password">
        <button type="submit">Create Account</button>
    </form>
</div>

<script>handleAuthTabs();</script>
