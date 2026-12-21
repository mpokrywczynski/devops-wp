# devops-wp

Projekt dyplomowy DevOps: prosty motyw blokowy WordPressa, budowany i wdrażany automatycznie.

Kod to tylko motyw (`theme/`). WordPress to oficjalny obraz, baza to MariaDB. Treści (baza i `uploads`) nie są wdrażane, tylko kopiowane w backupach.

## Uruchomienie lokalnie (WSL)

Wymagania: Docker z Compose, Node.js ≥ 20.19.

```bash
cp .env.example .env          # ustaw własne hasła
docker compose up -d --build  # http://localhost:8080
```

Pierwsza instalacja WordPressa i włączenie motywu:

```bash
docker compose exec wp wp core install --url=http://localhost:8080 --title=devops-wp \
  --admin_user=admin --admin_password=TWOJE-HASLO --admin_email=admin@example.com --skip-email
docker compose exec wp wp theme activate devops-wp
```

Style: źródło w `theme/scss/`, wynik w `theme/assets/css/main.min.css` (poza Gitem).

```bash
npm ci            # raz
npm run watch     # przebudowuje CSS po każdym zapisie
```

`compose.override.yaml` podpina lokalnie `theme/` do kontenera, więc zmiany widać po odświeżeniu strony.

## Strona główna (edytowalna w Gutenbergu)

Treść strony głównej to zwykła strona WordPressa, a nie kod. Szablon `templates/front-page.html` zawiera tylko nagłówek, treść strony i stopkę. Gotowy układ jest we wzorcu bloków `theme/patterns/landing.php`.

Na nowej instalacji (raz):

1. **Strony → Dodaj stronę** → w okienku wyboru wzorca wybierz **„Landing devops-wp”** → opublikuj.
2. **Ustawienia → Czytanie → Strona główna wyświetla: Statyczną stronę** → wybierz tę stronę.

Lokalnie to samo przez WP-CLI:

```bash
sed '1,/^?>$/d' theme/patterns/landing.php > /tmp/landing.html
docker compose cp /tmp/landing.html wp:/tmp/landing.html
ID=$(docker compose exec -T wp wp post create /tmp/landing.html --post_type=page \
  --post_title="Strona główna" --post_status=publish --porcelain)
docker compose exec -T wp wp option update show_on_front page
docker compose exec -T wp wp option update page_on_front "$ID"
```

Nagłówek i stopka to części szablonu – edycja w **Wygląd → Edytor**. Po zmianie plików w `patterns/` podnieś `Version` w `theme/style.css`, bo WordPress trzyma listę wzorców w pamięci podręcznej.

## Potok CI/CD (`.github/workflows/ci-cd.yml`)

| Krok | Co robi |
|---|---|
| Lint | `hadolint` dla Dockerfile, `php -l` dla `functions.php` |
| Build | obraz wielostopniowy: Node kompiluje Sass → WordPress + motyw, bez roota (port 8080) |
| Test | `docker compose up --wait`, instalacja WP, strona i CSS muszą zwrócić 200 |
| Skan | Trivy: krytyczne podatności, które mają poprawkę, zatrzymują potok |
| Publikacja | `docker/build-push-action`: obraz `ghcr.io/<repo>:<SHA commita>` (tylko `push`) |
| Wdrożenie | tylko `push` na `main`: motyw przez FTPS (`lftp mirror`) na Kylos |

Sekrety w GitHubie (Settings → Secrets and variables → Actions): `FTP_USER`, `FTP_PASSWORD`.

## Wersje

WordPress 7.2.0 (PHP 8.3, Apache), MariaDB 12.3.4, Node 24.24.0, sass 2.2.0, WP-CLI 2.12.0.
