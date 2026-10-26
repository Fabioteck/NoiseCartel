# PROFILO DI SVILUPPO - FABIO FRIGERI

## Dati Utente & Canale
- **Sviluppatore:** Fabio Frigeri (friggeriwk@gmail.com)
- **Modalità operativa:** Sessioni SSH dirette in produzione / VS Code Workspace.

## Infrastruttura & Stack Tecnologico
- **Hardware:** Raspberry Pi 4 (Server di Produzione)
- **OS / Web Server:** Ubuntu 24 + Apache + sqlite 
- **Backend:** PHP (Laravel) + Python (per task/script di supporto)
- **Database:** SQLite (Database locale in produzione)
- **Frontend:** Tailwind CSS + Vite (Compilazione asset in produzione)

## Progetto Corrente
- **Nome:** Noise Cartel (noisecartel.it)
- **Core:** Serata itinerante hard sound system culture / free tekno.
- **Funzionalità chiave:** Gestione eventi, prevendita biglietti online con Stripe, generazione pass d'ingresso in formato PDF con QR Code tramite Dompdf, logging locale delle email spedite.

## Regole d'Oro Immutabili
1. **PROTEZIONE DATABASE:** Divieto assoluto di eseguire `php artisan migrate:fresh` o `php artisan db:seed`. I dati reali su SQLite non devono MAI essere toccati o svuotati.
2. **STILE DEI PROMPT:** Fornisci esclusivamente prompt atomici, strutturati e pronti da dare in pasto a Gemini CLI.
3. **LOGICA DI AUDIT:** Ogni prompt per Gemini CLI deve includere la logica di "Audit-Fix Loop" (l'agente deve ispezionare, testare i log, controllare lo schema del DB e auto-correggersi autonomamente finché non è tutto blindato).
4. **NO TEORIA:** Niente spiegazioni teoriche prolisse o preamboli discorsivi. Vai dritto al punto, ai comandi e ai blocchi di codice.
