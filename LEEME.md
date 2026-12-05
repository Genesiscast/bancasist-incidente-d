# Laboratorio Incidente D (usar solo en su computadora, datos ficticios)
Requisitos: PHP con pdo_sqlite, Python (pip install semgrep sqlmap)

1. php init_db.php
2. php -S 127.0.0.1:8099 -t .
3. Vulnerable: http://127.0.0.1:8099/vulnerable/consulta.php?identidad=' OR '1'='1
4. SAST: semgrep scan --config reglas.yml vulnerable
         semgrep scan --config reglas.yml seguro
5. DAST vulnerable:
   sqlmap -u "http://127.0.0.1:8099/vulnerable/consulta.php?identidad=0801-0000-00001" --batch --dbms=sqlite --level=3 --risk=2 --technique=BEU --flush-session
6. DAST seguro: abra /seguro/consulta.php, copie la cookie PHPSESSID y el campo oculto csrf (F12), y ejecute:
   sqlmap -u "http://127.0.0.1:8099/seguro/consulta.php" --data="csrf=TOKEN&identidad=0801-0000-00001" -p identidad --cookie="PHPSESSID=SESION" --batch --dbms=sqlite --level=3 --risk=2 --technique=BEU --ignore-code=400 --flush-session
7. Control (sin validacion de formato): copie seguro/consulta.php a control/, cambie la condicion preg_match por false y repita el paso 6.
