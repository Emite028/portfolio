<?php
$skills = [
    [
        'icon' => 'fa-coffee',
        'title' => 'Java & Spring Framework',
        'description' => 'Java 8+, Spring Boot, Spring MVC, Spring Security'
    ],
    [
        'icon' => 'fa-database',
        'title' => 'Bancos de Dados & ORM',
        'description' => 'MySQL, PostgreSQL, Hibernate, JPA'
    ],
    [
        'icon' => 'fa-shield-alt',
        'title' => 'APIs & Segurança',
        'description' => 'RESTful APIs, JWT, OAuth2, Spring Security'
    ],
    [
        'icon' => 'fa-layer-group',
        'title' => 'Front-end & Web',
        'description' => 'HTML, CSS, Bootstrap, PHP, JavaScript'
    ],
    [
        'icon' => 'fa-code',
        'title' => 'Ferramentas & Build',
        'description' => 'Maven, Gradle, IntelliJ IDEA, Eclipse'
    ],
    [
        'icon' => 'fa-code-branch',
        'title' => 'DevOps & Versionamento',
        'description' => 'Git, Docker, Jenkins, Linux'
    ]
];
?>

<section id="skills" class="py-5 bg-white">
    <div class="container py-5">
        <h2 class="display-4 fw-bold text-center mb-5">Habilidades & Expertise</h2>
        <div class="row g-4">
            <?php foreach($skills as $skill): ?>
            <div class="col-md-6 col-lg-4">
                <div class="skill-card card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="skill-icon mb-3">
                            <i class="fas <?php echo $skill['icon']; ?> fa-3x text-primary"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3"><?php echo $skill['title']; ?></h3>
                        <p class="text-muted mb-0"><?php echo $skill['description']; ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>