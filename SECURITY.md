# Безопасность

## Брандмауэр (UFW)

Пример базовой конфигурации UFW для локального стенда:

```
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # Nginx
sudo ufw allow 3000/tcp  # Grafana
sudo ufw allow 9090/tcp  # Prometheus
sudo ufw allow 3100/tcp  # Loki
sudo ufw enable
sudo ufw status verbose
```

## Iptables пример (минимум)

```
sudo iptables -P INPUT DROP
sudo iptables -P FORWARD DROP
sudo iptables -P OUTPUT ACCEPT
sudo iptables -A INPUT -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT
sudo iptables -A INPUT -p tcp --dport 22 -j ACCEPT
sudo iptables -A INPUT -p tcp --dport 80 -j ACCEPT
sudo iptables -A INPUT -p tcp --dport 3000 -j ACCEPT
sudo iptables -A INPUT -p tcp --dport 9090 -j ACCEPT
sudo iptables -A INPUT -p tcp --dport 3100 -j ACCEPT
```

## WAF (ModSecurity)

Для интеграции с Nginx используйте образ с модулем `ModSecurity` или sidecar. В проде рекомендуется включить CRS (OWASP Core Rule Set) и вести алерты в Loki.


