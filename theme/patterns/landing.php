<?php
/**
 * Title: Landing devops-wp
 * Slug: devops-wp/landing
 * Categories: featured
 * Post Types: page
 * Block Types: core/post-content
 * Description: Strona główna projektu: hero, liczby, kroki potoku, karty, komendy i wezwanie do działania.
 */
?>
<!-- wp:group {"tagName":"section","className":"hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group hero"><!-- wp:paragraph {"className":"pigulka"} -->
<p class="pigulka">Projekt dyplomowy</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Od commita do działającej strony</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hero-opis"} -->
<p class="hero-opis">Każda zmiana w repozytorium przechodzi przez automatyczny potok: sprawdzenie kodu, budowę obrazu, test, skan bezpieczeństwa i wdrożenie. Bez ręcznego wgrywania plików.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://github.com/mpokrywczynski/devops-wp">Zobacz kod na GitHubie</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#potok">Jak działa potok</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->

<!-- wp:columns {"className":"liczby"} -->
<div class="wp-block-columns liczby"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"liczba"} -->
<p class="liczba">6</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>etapów potoku przy każdym pushu</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"liczba"} -->
<p class="liczba">1</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>komenda, żeby uruchomić całość lokalnie</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"liczba"} -->
<p class="liczba">0</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>haseł i kluczy w repozytorium</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"tagName":"section","anchor":"potok","className":"panel","layout":{"type":"constrained"}} -->
<section id="potok" class="wp-block-group panel"><!-- wp:heading {"className":"tytul-sekcji"} -->
<h2 class="wp-block-heading tytul-sekcji">Jak działa potok</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"kroki"} -->
<ol class="wp-block-list kroki"><!-- wp:list-item -->
<li><strong>Lint</strong> – hadolint sprawdza Dockerfile, PHP sprawdza składnię motywu.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Build</strong> – obraz wielostopniowy: Node kompiluje Sass do CSS, a do WordPressa trafia tylko gotowy motyw.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Test</strong> – stos startuje w potoku, WordPress się instaluje, a strona i style muszą odpowiedzieć kodem 200.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Skan</strong> – Trivy zatrzymuje potok przy krytycznej podatności, która ma poprawkę.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Publikacja</strong> – obraz trafia do rejestru GHCR z tagiem równym SHA commita.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Wdrożenie</strong> – tylko push na <code>main</code>. Gałęzie boczne się budują i testują, ale nie wdrażają.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></section>
<!-- /wp:group -->

<!-- wp:heading {"className":"tytul-sekcji"} -->
<h2 class="wp-block-heading tytul-sekcji">Co tu działa</h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"karty"} -->
<div class="wp-block-columns karty"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Kontenery</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Oficjalny obraz WordPressa z dołożonym motywem. Apache na porcie 8080, bez uprawnień roota.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Infrastruktura w kodzie</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Wersje, konfiguracja i potok są w Gicie. Sekrety żyją w GitHubie, nie w plikach.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Dane osobno</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Wdrażany jest tylko kod. Baza i przesłane pliki są poza obrazem i chronione kopiami zapasowymi.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading {"className":"tytul-sekcji"} -->
<h2 class="wp-block-heading tytul-sekcji">Uruchom lokalnie</h2>
<!-- /wp:heading -->

<!-- wp:code -->
<pre class="wp-block-code"><code>git clone https://github.com/mpokrywczynski/devops-wp.git &amp;&amp; cd devops-wp
cp .env.example .env
docker compose up -d --build    # http://localhost:8080</code></pre>
<!-- /wp:code -->

<!-- wp:list {"className":"stos"} -->
<ul class="wp-block-list stos"><!-- wp:list-item -->
<li>WordPress 7.2</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>PHP 8.3</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>MariaDB 12.3</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Docker</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>GitHub Actions</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Trivy</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>GHCR</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Sass</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:group {"tagName":"section","className":"cta","layout":{"type":"constrained"}} -->
<section class="wp-block-group cta"><!-- wp:heading -->
<h2 class="wp-block-heading">Kod jest otwarty</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Repozytorium, potok i historia zmian są publiczne. Można je sklonować i postawić od zera.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://github.com/mpokrywczynski/devops-wp">Przejdź do repozytorium</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
