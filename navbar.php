<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand" href="index.php">🎓 MyStudyPlanner</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="tugas.php">Daftar Tugas</a></li>
                <li class="nav-item"><a class="nav-link" href="timer.php">⏱️ Timer Belajar</a></li>
            </ul>
            <span class="navbar-text text-white me-3">
                Halo, <b><?= $_SESSION['nama'] ?></b>
            </span>
            <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
        </div>
    </div>
</nav>