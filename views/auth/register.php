<div class="content width-50" style="margin: auto">
    <h2>Register</h2>
    <form action="/register" method="post" class="flex flex-column justify-between items-center width-100">
        <div class="input flex items-center justify-between width-100">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required minlength="3">
        </div>

        <div class="input flex items-center justify-between width-100">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required minlength="6">
        </div>

        <div>
            <button type="submit" class="button">Register</button>
        </div>
    </form>
    <p class="padding-1">Already have an account? <a href="/login">Login</a></p>
</div>
