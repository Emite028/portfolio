<?php
$projects = [
    [
        'title' => 'Sistema de E-Commerce',
        'description' => 'Plataforma completa de e-commerce desenvolvida com Spring Boot, incluindo carrinho de compras, pagamentos e painel administrativo.',
        'image' => 'https://images.unsplash.com/photo-1687524690542-2659f268cde8?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlY29tbWVyY2UlMjB3ZWJzaXRlJTIwZGFzaGJvYXJkfGVufDF8fHx8MTc3MjUxMzMwMXww&ixlib=rb-4.1.0&q=80&w=1080',
        'tags' => ['Spring Boot', 'MySQL', 'Bootstrap', 'Hibernate'],
        'github' => '#',
        'demo' => '#'
    ],
    [
        'title' => 'API de Gerenciamento',
        'description' => 'RESTful API para gestão de projetos e tarefas com autenticação JWT, validações e documentação Swagger.',
        'image' => 'https://images.unsplash.com/photo-1717996563514-e3519f9ef9f7?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2Rlcm4lMjB3ZWIlMjBhcHBsaWNhdGlvbiUyMGRlc2lnbnxlbnwxfHx8fDE3NzI0NjQ2MTF8MA&ixlib=rb-4.1.0&q=80&w=1080',
        'tags' => ['Java', 'Spring Security', 'PostgreSQL', 'Swagger'],
        'github' => '#',
        'demo' => '#'
    ],
    [
        'title' => 'Sistema Web Corporativo',
        'description' => 'Sistema web para gestão interna com PHP no front-end e Java no back-end, integração com APIs externas.',
        'image' => 'https://images.unsplash.com/photo-1605108222700-0d605d9ebafe?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2JpbGUlMjBhcHAlMjBpbnRlcmZhY2V8ZW58MXx8fHwxNzcyNDQ3OTk0fDA&ixlib=rb-4.1.0&q=80&w=1080',
        'tags' => ['Java', 'PHP', 'HTML/CSS', 'Maven'],
        'github' => '#',
        'demo' => '#'
    ]
];
?>

<section id="projects" class="py-5 bg-light">
    <div class="container py-5">
        <h2 class="display-4 fw-bold text-center mb-3">Projetos em Destaque</h2>
        <p class="text-center text-muted mb-5 fs-5 mx-auto" style="max-width: 700px;">
            Aqui estão alguns dos meus projetos recentes que demonstram minhas habilidades em desenvolvimento back-end
        </p>
        <div class="row g-4">
            <?php foreach($projects as $project): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm project-card">
                    <img src="<?php echo $project['image']; ?>" 
                         class="card-img-top" 
                         alt="<?php echo $project['title']; ?>"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3"><?php echo $project['title']; ?></h3>
                        <p class="text-muted mb-3"><?php echo $project['description']; ?></p>
                        <div class="mb-3">
                            <?php foreach($project['tags'] as $tag): ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">
                                <?php echo $tag; ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                        <div class="d-flex gap-3">
                            <a href="<?php echo $project['github']; ?>" class="text-decoration-none text-dark">
                                <i class="fab fa-github me-1"></i> Código
                            </a>
                            <a href="<?php echo $project['demo']; ?>" class="text-decoration-none text-dark">
                                <i class="fas fa-external-link-alt me-1"></i> Documentação
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>