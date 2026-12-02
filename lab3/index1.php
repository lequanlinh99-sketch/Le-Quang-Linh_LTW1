
<?php require_once "includes/header.php"?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
            <a class="navbar-brand fw-semibold" href="index1.php">Navbar scroll</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#lab3Nav" aria-controls="lab3Nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="lab3Nav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index1.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#section-1">Liên kết 1</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="link2Dropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Liên kết 2
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="link2Dropdown">
                            <li><a class="dropdown-item" href="#section-1">Mục con 1</a></li>
                            <li><a class="dropdown-item" href="#section-2">Mục con 2</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#section-3">Liên kết 3</a>
                    </li>
                </ul>
                <form class="d-flex" role="search" onsubmit="return false;">
                    <input class="form-control form-control-sm me-2" type="search" placeholder="Nhập..." aria-label="Search">
                    <button class="btn btn-outline-success btn-sm" type="submit">Tìm</button>
                </form>
            </div>
        </nav>
<main class="p-4">
            <section id="section-1" class="lorem-section mb-4">
                <h2>Lorem ipsum dolor sit amet.</h2>
                <p>
                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aliquam id quasi voluptas saepe!
                    Quasi repellat aliquid est dolorem quidem tenetur error ad similique, molestias non, iste
                    exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptates facilis nobis
                    et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quia quam nisi accusamus explicabo
                    vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum.
                </p>
            </section>

            <section id="section-2" class="lorem-section mb-4">
                <h2>Lorem ipsum dolor sit amet.</h2>
                <p>
                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aliquam id quasi voluptas saepe!
                    Quasi repellat aliquid est dolorem quidem tenetur error ad similique, molestias non, iste
                    exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptates facilis nobis
                    et ducimus esse! Consequuntur voluptate voluptatum totam pariatur nostrum asperiores deserunt
                    consectetur ipsa iste delectus! Iusto, totam hic suscipit est earum magni quisquam blanditiis.
                </p>
            </section>

            <section id="section-3" class="lorem-section">
                <h2>Lorem ipsum dolor sit amet.</h2>
                <p>
                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Aliquam id quasi voluptas saepe!
                    Quasi repellat aliquid est dolorem quidem tenetur error ad similique, molestias non, iste
                    exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptates facilis nobis
                    et ducimus esse! Eveniet numquam eum laboriosam sed tempora unde ipsum delectus mollitia sequi
                    dolorem explicabo. Harum in minima possimus!
                </p>
            </section>
        </main>

 </body>
 </html>
 <?php require_once "includes/footer.php"?>