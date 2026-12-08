# Technical plan: Assist + WordPress + MCP + ChatGPT

Road Aid Europe — AI Travel & Mobility 2027  
Status: planning document (no ChatGPT Business subscription required for claiming)

## Goals

1. Keep WordPress as the source of truth for public service content, coverage and contact facts.
2. Expose a controlled Assist layer that answers roadside questions with approved facts only.
3. Optionally connect that Assist layer to ChatGPT via Business Hub / Business Agent and, later, MCP.

## Current baseline

- WordPress site: https://roadaideurope.com/
- Structured data: Organization + AutomotiveBusiness / EmergencyService / LocalBusiness
- Discovery aids: Yoast sitemap, robots.txt, experimental `/llms.txt`
- Analytics: Site Kit / gtag with AI referral events (`ai_referral`, phone/WhatsApp conversions tagged with `ai_source`)

## Architecture (proposed)

```
[WordPress CMS]
   |  REST / approved content export
   v
[Assist knowledge pack]  ← curated facts, phone, coverage, services, disclaimers
   |                      ← refresh via cron or webhook on publish
   +--> [MCP server] ----> ChatGPT / Cursor / other MCP clients
   +--> [ChatGPT Business Agent] (if eligible) via Business Hub guidelines + links
   +--> [Website Assist widget] (optional later)
```

### Layer responsibilities

| Layer | Owns | Must not |
|---|---|---|
| WordPress | Pages, posts, phone numbers, coverage, legal pages | Run unconstrained model replies |
| Assist knowledge pack | Versioned JSON/Markdown facts + escalation rules | Invent prices or medical advice |
| MCP server | Authenticated read tools: `get_services`, `get_coverage`, `get_contact`, `get_emergency_steps` | Write to production without human approval |
| ChatGPT Business Agent | Conversational UX using Hub content + guidelines | Impersonate emergency services (112) |

## MCP tool sketch

Read-only tools first:

1. `get_business_profile` — name, phones, hours, languages
2. `get_services` — towing, replacement car, Fly & Fix, etc.
3. `get_coverage` — cities / nationwide note
4. `get_emergency_protocol` — safety steps + when to call 112 vs Road Aid
5. `get_blog_guides` — links to approved articles only

Auth: shared secret or OAuth for host MCP; no public unauthenticated write tools.

## ChatGPT path (near term)

1. Claim Road Aid Europe in [Business Hub](https://openai.com/business/businesses-in-chatgpt/) with authorized owner account.
2. Verify via website domain / business email / phone as offered.
3. Publish accurate profile (services, service area Albania, 24/7 phone).
4. If Business Agent is offered for this category: configure guidelines (no medical diagnosis, escalate to phone, never replace 112).
5. Share agent link on site/footer when available.

Eligibility note (OpenAI, Nov–Dec 2026): claiming is available to eligible businesses with a website; Business Agents started with ecommerce/online services (US first, then expanded outside US). Local roadside assistance may claim a profile even if Agent publishing is gated — verify inside Hub after claim.

## WordPress integration steps

1. Maintain single contact helpers (`road_aid_get_emergency_phone`, email, WhatsApp).
2. Export Assist pack from those helpers + Coverage settings + service catalog.
3. Keep Schema.org aligned with the same facts.
4. Add webhook/cron to refresh Assist pack when pages update.
5. Optional: shortcode/block “Ask Assist” that deep-links to ChatGPT agent or on-site chat later.

## Safety / compliance

- Clear disclaimer: coordination service, not emergency medical/police replacement.
- Always surface +355 4 452 7122 and 112 for injuries.
- Log Assist/MCP answers for audit; no PII retention beyond operational need.
- Human approval for any price quotes beyond published ranges.

## Delivery phases

**Phase A — now**  
Schema, llms.txt, page metas, GA4 AI referrals, CWV/TTFB hardening, Business Hub claim attempt.

**Phase B**  
Assist knowledge pack generator from WordPress; staging MCP with read-only tools.

**Phase C**  
ChatGPT Business Agent (if eligible) + site link; conversion tracking from agent traffic.

**Phase D**  
Optional on-site Assist UI wired to the same knowledge pack.

## Success metrics

- Mentions / clicks in Business Hub insights
- GA4 `ai_referral` and AI-tagged phone/WhatsApp conversions
- TTFB and Core Web Vitals on mobile
- Index coverage in Google + Bing
- Zero critical schema / NAP inconsistencies
