🗺️ Roadmap API de Contas a Pagar
Fase 1 – MVP (o básico bem feito)

🎯 Objetivo: ter um CRUD simples, padronizado e com dados confiáveis.

✅ CRUD de contas (bills) com campos:
id, name, value_to_pay, expiration_date, is_paid, created_at, updated_at.

✅ Retornar datas em ISO 8601.

✅ Validações:

expiration_date não pode ser vazio.

value_to_pay deve ser > 0.

✅ Status calculado:

pending, overdue, paid.

✅ Endpoint para listar contas pagas, pendentes e atrasadas.

Fase 2 – Usabilidade (ajuda o usuário no dia a dia)

🎯 Objetivo: facilitar a gestão.

🔹 Relatórios mensais:

/bills/summary?month=YYYY-MM → total pago, total em atraso, total a pagar.

🔹 Endpoint expiring soon:

/bills/expiring-soon → contas que vencem nos próximos X dias.

🔹 Categorias (moradia, saúde, lazer, etc).

🔹 Pagamentos parciais (amount_paid, remaining_value).

🔹 Adicionar campo notes para observações.

Fase 3 – Automação

🎯 Objetivo: reduzir esforço manual.

🔹 Recorrência:

Campo is_recurring e recurrence_period (monthly, weekly).

Quando pago → gera automaticamente a próxima conta.

🔹 Desconto e multa/juros:

discount_value, fine_value, interest_per_day.

Calcular final_value dinamicamente.

🔹 Anexos: upload de comprovantes, boletos, notas.

Fase 4 – Multiusuário e Colaboração

🎯 Objetivo: permitir uso em equipe ou família.

🔹 Autenticação (JWT/Passport/Sanctum).

🔹 user_id para cada conta.

🔹 Compartilhamento de contas (ex: aluguel dividido).

🔹 Permissões: admin, usuário comum.

Fase 5 – Insights e Integrações

🎯 Objetivo: transformar em algo inteligente e conectado.

🔹 Dashboards (estatísticas agregadas).

🔹 Exportar relatórios em PDF/Excel.

🔹 Integração com notificações (email, push, WhatsApp → opcional).

🔹 API pública para integração com apps de terceiros.

🔹 Sugestões automáticas (ex: "Sua conta de luz aumentou 20% em relação ao mês passado").

Fase 6 – Extra (se quiser virar produto real)

🎯 Objetivo: virar SaaS ou app completo.

🔹 Multi-tenancy (um banco por cliente ou esquema por cliente).

🔹 Planos pagos (ex: free limitado a X contas, premium com relatórios avançados).

🔹 Aplicativo mobile (React Native) consumindo a API.

🔹 Notificações automáticas via CRON (aviso antes do vencimento).

📌 Resumo de prioridades:

Fase 1 → CRUD + status + padrão ISO (API básica mas útil).

Fase 2 → relatórios + expiring soon (já dá valor real pro usuário).

Fase 3 → recorrência e automações (diferencial).

Fase 4 em diante → só se quiser escalar como produto.

## LEMBRETES
- Criar Gerenciamento de carteira. (ex: saldo atual: 1000)
- Possibilidade de adicionar um sálario (ex: usuario ganha 5000/mes X total de contas = 3000 então o saldo do mes é de 2000 )
- Verificar a possibilidade de gerencias investimentos/valor guardado;
