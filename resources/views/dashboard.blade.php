<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>
<button onclick="logout()">Logout</button>

<script>
    function logout() {
        localStorage.removeItem("token");
        window.location.href = "/login";
    }
</script>

</body>
</html>
