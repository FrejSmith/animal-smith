#!/bin/bash

echo "Création de la base de données et de l'admin Animal Smith..."

if ! command -v docker >/dev/null 2>&1; then
    echo "Docker n'est pas installé. Installe Docker Desktop ou Docker Engine d'abord."
    exit 1
fi

if ! command -v docker-compose >/dev/null 2>&1 && ! docker compose version >/dev/null 2>&1; then
    echo "Docker Compose n'est pas disponible."
    exit 1
fi

docker compose up -d --build

echo ""
echo "✅ Services démarrés :"
echo "- Site : http://localhost:8000/index.php"
echo "- phpMyAdmin : http://localhost:8080/phpmyadmin"
echo ""
echo "📌 Compte admin : voir le README (pensez à changer le mot de passe par défaut)."
echo ""
echo "📌 phpMyAdmin : serveur db, identifiants définis dans docker-compose.yml / .env"
