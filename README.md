# PHP Monitoring Stack (Docker)

Полноценный стенд: Nginx + PHP-FPM + MariaDB + Prometheus + Grafana + Loki + Promtail + экспортеры.

## Быстрый старт

```bash
# Запуск
./scripts/deploy.sh

# Бэкап
./scripts/backup.sh

# Восстановление
./scripts/restore.sh backups/your-file.sql.gz

# Логи docker-compose
./scripts/logs.sh
```

- Приложение: `http://localhost`
- Prometheus: `http://localhost:9090`
- Grafana: `http://localhost:3000` (admin / admin)
- Loki ready: `http://localhost:3100/ready`
- Статус Nginx: `http://localhost/nginx_status`

## Переменные окружения

Заданы в `docker-compose.yml` у сервиса `php` и `db`.

## Мониторинг

Prometheus собирает метрики из экспортеров: `nginx`, `mysqld_exporter`, `php_fpm_exporter`. Grafana провиженит datasources и дашборд `overview.json`.

## Логи

Promtail читает json-логи контейнеров Docker и отправляет в Loki. В Grafana добавьте Explore → Loki.

## Безопасность

Смотрите `SECURITY.md` (ufw/iptables, рекомендации по WAF/ModSecurity).

## Troubleshooting

- Если `mysqld_exporter` падает: проверьте пользователя `exporter` и пароль в `DATA_SOURCE_NAME`.
- Если `nginx_exporter` недоступен: убедитесь, что `nginx_status` разрешён для вашей подсети в `nginx.conf`.
- Если нет метрик PHP-FPM: проверьте `pm.status_path=/status` в образе PHP и цель `PHP_FPM_SCRAPE_URI`.
- Если Grafana пустая: убедитесь, что каталоги провиженинга смонтированы корректно.

## Лицензия

MIT
