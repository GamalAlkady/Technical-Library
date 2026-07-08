<div class="content width-50" style="margin: auto">
    <h2>Login</h2>
    <form action="/login" method="post" class="flex flex-column justify-between items-center width-100">
        <div class="input flex items-center justify-between width-100">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required>
        </div>

        <div class="input flex items-center justify-between width-100">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div>
            <button type="submit" class="button">Login</button>
        </div>
    </form>
    <p class="padding-1">Don't have an account? <a href="/register">Register</a></p>
</div>
