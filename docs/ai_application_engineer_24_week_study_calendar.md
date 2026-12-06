# AI Application Engineer: 24-Week Nightly Study Calendar

**Stack:** React (TS) + Node.js (TS) + Symfony (MVC PHP)

**Schedule:** 22:00 – 00:00 (2 Hours / Night)

**Project:** AI Knowledge & Customer Operations Hub (Monorepo)

> **How to Import into Craft:**
>
> 1. Save this file as `ai_engineer_study_calendar.md`.
>
> 2. Open **Craft**, click **Import** (or drag and drop the `.md` file into a folder).
>
> 3. Craft will automatically convert all `- [ ]` items into interactive checkboxes and headings into navigable sections.

## Standard Nightly Routine (22:00 – 00:00)

* **22:00 – 22:45 (45 min):** Course videos, documentation, or architecture reading.

* **22:45 – 23:45 (60 min):** Hands-on coding in the monorepo (`/apps/core-api`, `/apps/ai-gateway`, `/apps/web`).

* **23:45 – 00:00 (15 min):** Commit code to Git, log blockers, and check off today's tasks.

# Phase 1: Production RAG & Async Ingestion (Weeks 1–6)

**Primary Course:** *Retrieval Augmented Generation (RAG)* — DeepLearning.AI

### Week 1: Monorepo Setup & Symfony Core Entities

* \[ \] **Mon (22:00–00:00):** Init monorepo (`/apps/core-api`, `/apps/ai-gateway`, `/apps/web`) + root `docker-compose.yml` (PostgreSQL with `pgvector`, Redis).

* \[ \] **Tue (22:00–00:00):** Bootstrap Symfony project in `/apps/core-api`; configure Doctrine ORM and database connection.

* \[ \] **Wed (22:00–00:00):** Course: RAG Module 1 (Intro & Architecture) + Design `Document` and `DocumentChunk` Doctrine entities.

* \[ \] **Thu (22:00–00:00):** Create Symfony Migrations; enable `pgvector` extension and `tsvector` column in PostgreSQL.

* \[ \] **Fri (22:00–00:00):** Build Symfony CRUD Controller & DTO validation for uploading/managing knowledge articles and PDFs.

* \[ \] **Sat (22:00–00:00):** Test Symfony API endpoints via Postman/Bruno; verify database persistence.

* \[ \] **Sun (22:00–00:00):** Weekly review, clean up Git commits, and rest/buffer.

### Week 2: Async Document Ingestion with Symfony Messenger

* \[ \] **Mon (22:00–00:00):** Course: RAG Module 2 (Chunking Strategies) + Install Symfony Messenger & Redis transport.

* \[ \] **Tue (22:00–00:00):** Implement text extraction (PDF/Markdown) and recursive character chunking service in Symfony.

* \[ \] **Wed (22:00–00:00):** Create `ProcessDocumentMessage` and Messenger Handler to chunk documents asynchronously.

* \[ \] **Thu (22:00–00:00):** Integrate Gemini Embeddings API inside the Symfony worker; store vectors in `pgvector`.

* \[ \] **Fri (22:00–00:00):** Add retry policies and failed-message queue handling in Symfony Messenger.

* \[ \] **Sat (22:00–00:00):** End-to-end test: Upload 5 sample documents and verify chunks + embeddings populate in Postgres.

* \[ \] **Sun (22:00–00:00):** Weekly review & document ingestion flow in README.

### Week 3: Node.js Retrieval Service & Hybrid Search

* \[ \] **Mon (22:00–00:00):** Course: RAG Module 3 (Vector & Keyword Search) + Bootstrap Node.js (TypeScript) in `/apps/ai-gateway`.

* \[ \] **Tue (22:00–00:00):** Connect Node.js to PostgreSQL (`pg` or Drizzle/Prisma) with read-only access to `DocumentChunk`.

* \[ \] **Wed (22:00–00:00):** Implement vector similarity search (cosine distance) in Node.js using Gemini query embeddings.

* \[ \] **Thu (22:00–00:00):** Implement PostgreSQL full-text search (BM25/`ts_rank`) + Reciprocal Rank Fusion (RRF) for Hybrid Search.

* \[ \] **Fri (22:00–00:00):** Add metadata filtering (document category, date, access role) to the hybrid query.

* \[ \] **Sat (22:00–00:00):** Test hybrid search vs. pure vector search on exact-match acronyms and IDs.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 4: Reranking & Streaming Grounded Answers

* \[ \] **Mon (22:00–00:00):** Course: RAG Module 4 (Reranking & Context Windows) + Research lightweight cross-encoder rerankers.

* \[ \] **Tue (22:00–00:00):** Add a reranking step in Node.js to re-score top-20 hybrid chunks down to top-5.

* \[ \] **Wed (22:00–00:00):** Build the RAG prompt template enforcing strict inline citations (e.g., `[1]`, `[2]`) and "I don't know" fallback.

* \[ \] **Thu (22:00–00:00):** Implement Server-Sent Events (SSE) streaming endpoint in Node.js using Gemini API.

* \[ \] **Fri (22:00–00:00):** Return structured citation metadata alongside the streamed text chunks.

* \[ \] **Sat (22:00–00:00):** Test streaming endpoint with `curl` and verify citation accuracy.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 5: React Knowledge Search & Citation UI

* \[ \] **Mon (22:00–00:00):** Bootstrap React (Vite + TypeScript + Tailwind) in `/apps/web`.

* \[ \] **Tue (22:00–00:00):** Build the Chat/Search layout and connect to the Node.js SSE streaming endpoint.

* \[ \] **Wed (22:00–00:00):** Implement real-time Markdown rendering and clickable inline citation badges (`[1]`).

* \[ \] **Thu (22:00–00:00):** Build the Source Inspector side panel highlighting the exact chunk text and relevance score.

* \[ \] **Fri (22:00–00:00):** Add a simple Document Upload modal in React wired to the Symfony upload API.

* \[ \] **Sat (22:00–00:00):** Full-stack integration test: Upload doc in React → Symfony indexes → Query & cite in React.

* \[ \] **Sun (22:00–00:00):** Weekly review & UI polish.

### Week 6: RAG Benchmarking & Phase 1 Milestone

* \[ \] **Mon (22:00–00:00):** Course: RAG Module 5 (RAG Evaluation Metrics: Recall@k, MRR).

* \[ \] **Tue (22:00–00:00):** Create a 20-question golden test set (`eval_rag.json`) with expected source document IDs.

* \[ \] **Wed (22:00–00:00):** Write a Node.js benchmark script to measure Recall@5 and median retrieval latency.

* \[ \] **Thu (22:00–00:00):** Tune chunk size, overlap, and RRF weights; re-run benchmark to log improvements.

* \[ \] **Fri (22:00–00:00):** Update root README with Phase 1 architecture diagram and benchmark numbers.

* \[ \] **Sat (22:00–00:00):** Tag release `v0.1.0-rag` in Git.

* \[ \] **Sun (22:00–00:00):** Rest & celebrate Phase 1 completion!

# Phase 2: Stateful Agents, Tool Calling & MCP (Weeks 7–12)

**Primary Courses:** *Agentic AI* (DeepLearning.AI), *Hugging Face Agents Course*, *MCP Course*

### Week 7: Symfony Business APIs & Security (RBAC)

* \[ \] **Mon (22:00–00:00):** Course: *Agentic AI* (Weeks 1–2 concepts: reflection & tool use).

* \[ \] **Tue (22:00–00:00):** Create `Customer`, `Ticket`, and `DraftQuote` entities and migrations in Symfony.

* \[ \] **Wed (22:00–00:00):** Build REST endpoints for searching customers and creating draft tickets/quotes with strict DTO validation.

* \[ \] **Thu (22:00–00:00):** Implement Symfony Security Voters (RBAC) + JWT/API-key auth for internal service-to-service calls.

* \[ \] **Fri (22:00–00:00):** Add an `AuditLog` entity in Symfony to record every mutation triggered by users or AI agents.

* \[ \] **Sat (22:00–00:00):** Seed Postgres with realistic mock customer/ticket data and test RBAC rules.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 8: Custom TypeScript MCP Server

* \[ \] **Mon (22:00–00:00):** Course: *MCP Course* (DeepLearning.AI or Hugging Face) — Protocol & Architecture.

* \[ \] **Tue (22:00–00:00):** Initialize MCP Server module inside `/apps/ai-gateway` using `@modelcontextprotocol/sdk`.

* \[ \] **Wed (22:00–00:00):** Define Zod schemas and implement read-only MCP tools (`search_customers`, `get_customer_history`).

* \[ \] **Thu (22:00–00:00):** Implement write-action MCP tools (`create_draft_quote`, `update_ticket_status`) calling Symfony APIs.

* \[ \] **Fri (22:00–00:00):** Test the MCP server using MCP Inspector; verify schema validation and error messages.

* \[ \] **Sat (22:00–00:00):** Add structured error handling so Symfony validation errors return clean instructions to the LLM.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 9: LangGraph.js Stateful Agent Foundations

* \[ \] **Mon (22:00–00:00):** Course: *Hugging Face Agents Course* (State machines & LangGraph concepts).

* \[ \] **Tue (22:00–00:00):** Install `langgraph` in Node.js; define the Agent State (messages, retrieved docs, pending actions).

* \[ \] **Wed (22:00–00:00):** Build the core agent graph: `Router` → `RAG Node` or `Tool-Calling Node` → `Response Node`.

* \[ \] **Thu (22:00–00:00):** Connect LangGraph.js to your custom MCP Server tools.

* \[ \] **Fri (22:00–00:00):** Add PostgreSQL/Redis checkpointing in LangGraph so multi-turn conversations persist state.

* \[ \] **Sat (22:00–00:00):** Test multi-step reasoning (e.g., "Look up Customer X, check policy docs, draft a quote").

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 10: Human-in-the-Loop (HITL) & Failure Recovery

* \[ \] **Mon (22:00–00:00):** Course: *Agentic AI* (Planning, retries, and human-in-the-loop patterns).

* \[ \] **Tue (22:00–00:00):** Configure LangGraph `interruptBefore` on all write tools (`create_draft_quote`, `update_ticket_status`).

* \[ \] **Wed (22:00–00:00):** Create Node.js endpoints to resume, edit arguments, or reject a paused agent thread.

* \[ \] **Thu (22:00–00:00):** Add retry logic and max-iteration caps to prevent infinite agent loops.

* \[ \] **Fri (22:00–00:00):** Stream intermediate agent step events (e.g., `tool_start`, `tool_end`, `awaiting_approval`) via SSE.

* \[ \] **Sat (22:00–00:00):** Test full pause → approve → Symfony commit → AuditLog verification flow.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 11: React Agent Workspace & Approval Cards

* \[ \] **Mon (22:00–00:00):** Design React UI state to display live agent reasoning steps and tool calls.

* \[ \] **Tue (22:00–00:00):** Build collapsible "Agent Thinking / Tool Execution" timeline components.

* \[ \] **Wed (22:00–00:00):** Build interactive **HITL Approval Cards** (inspect payload, edit fields, Approve / Reject buttons).

* \[ \] **Thu (22:00–00:00):** Wire Approval Cards to the Node.js resume/reject endpoints and handle post-approval streaming.

* \[ \] **Fri (22:00–00:00):** Add conversation history sidebar backed by LangGraph thread IDs.

* \[ \] **Sat (22:00–00:00):** End-to-end UX testing of read + write agent workflows in React.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 12: Phase 2 Hardening & Milestone

* \[ \] **Mon (22:00–00:00):** Write integration tests for MCP tool schemas and Symfony RBAC enforcement.

* \[ \] **Tue (22:00–00:00):** Test edge cases: malformed tool arguments, Symfony 403/500 errors, and user rejections.

* \[ \] **Wed (22:00–00:00):** Record a 2-minute demo video of the HITL agent workflow for your portfolio.

* \[ \] **Thu (22:00–00:00):** Update README with MCP & LangGraph architecture diagrams.

* \[ \] **Fri (22:00–00:00):** Refactor any messy TypeScript/PHP code from Phase 2.

* \[ \] **Sat (22:00–00:00):** Tag release `v0.2.0-agents-mcp` in Git.

* \[ \] **Sun (22:00–00:00):** Rest & celebrate Phase 2 completion!

# Phase 3: AI Evals, Observability & Guardrails (Weeks 13–18)

**Primary Courses:** *Evaluating AI Agents* (DeepLearning.AI), *AI Evals For Engineers & PMs* (Maven)

### Week 13: Observability & Trace Logging

* \[ \] **Mon (22:00–00:00):** Course: *Evaluating AI Agents* (Module 1: Tracing & Observability).

* \[ \] **Tue (22:00–00:00):** Add self-hosted **Langfuse** (or Arize Phoenix) to your root `docker-compose.yml`.

* \[ \] **Wed (22:00–00:00):** Instrument Node.js LangGraph and Gemini calls with OpenTelemetry / Langfuse SDK.

* \[ \] **Thu (22:00–00:00):** Log latency, token counts, cost estimates, and retrieved chunk IDs on every trace.

* \[ \] **Fri (22:00–00:00):** Propagate user IDs and session IDs from React → Node.js → Langfuse traces.

* \[ \] **Sat (22:00–00:00):** Run 15 varied queries and inspect full trace waterfalls in the Langfuse UI.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 14: User Feedback Loop & Golden Datasets in Symfony

* \[ \] **Mon (22:00–00:00):** Course: *AI Evals* (Error Analysis & Building Golden Datasets).

* \[ \] **Tue (22:00–00:00):** Create `EvalDataset`, `EvalCase`, and `UserFeedback` entities in Symfony.

* \[ \] **Wed (22:00–00:00):** Add thumbs-up / thumbs-down + correction comment buttons to React chat messages.

* \[ \] **Thu (22:00–00:00):** Wire React feedback to Symfony API and link it to the corresponding Langfuse Trace ID.

* \[ \] **Fri (22:00–00:00):** Build a simple Symfony Admin view (or API) to promote bad responses into the Golden Eval Dataset.

* \[ \] **Sat (22:00–00:00):** Curate 50+ test cases covering RAG grounding, tool selection, and refusal/edge cases.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 15: Automated LLM-as-a-Judge Pipeline

* \[ \] **Mon (22:00–00:00):** Course: *Evaluating AI Agents* (Module 2: LLM-as-a-Judge & Calibration).

* \[ \] **Tue (22:00–00:00):** Build a Node.js CLI eval runner (`npm run eval`) that fetches the 50+ test cases.

* \[ \] **Wed (22:00–00:00):** Implement deterministic code graders (valid JSON, correct MCP tool called, latency < threshold).

* \[ \] **Thu (22:00–00:00):** Implement LLM-as-a-Judge rubrics for Faithfulness (no hallucinations) and Answer Relevance.

* \[ \] **Fri (22:00–00:00):** Calibrate judge prompts against your own manual grades on 20 samples.

* \[ \] **Sat (22:00–00:00):** Run full eval suite and store versioned results in Postgres/Langfuse.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 16: Guardrails & Security Hardening

* \[ \] **Mon (22:00–00:00):** Study OWASP Top 10 for LLMs (Prompt Injection, PII Leakage, Excessive Agency).

* \[ \] **Tue (22:00–00:00):** Add an input guardrail middleware in Node.js to detect prompt injection attempts.

* \[ \] **Wed (22:00–00:00):** Add PII detection/redaction (emails, phone numbers, credit cards) before sending data to LLMs.

* \[ \] **Thu (22:00–00:00):** Add output validation to ensure the agent never leaks system prompts or unauthorized customer IDs.

* \[ \] **Fri (22:00–00:00):** Add 15 adversarial red-team prompts to your Golden Eval Dataset and run `npm run eval`.

* \[ \] **Sat (22:00–00:00):** Fix any guardrail bypasses discovered during red-teaming.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 17: CI/CD Eval Gating & React Eval Dashboard

* \[ \] **Mon (22:00–00:00):** Create a GitHub Actions workflow that runs `npm run eval` on Pull Requests.

* \[ \] **Tue (22:00–00:00):** Configure CI to fail the build if pass rate drops below 85% or groundedness regresses.

* \[ \] **Wed (22:00–00:00):** Build a React **Eval & Observability Dashboard** page (`/admin/evals`).

* \[ \] **Thu (22:00–00:00):** Display prompt version comparisons: Pass Rate, Groundedness, p95 Latency, and Cost / 1k requests.

* \[ \] **Fri (22:00–00:00):** Add a table of failed eval cases with links to inspect the exact trace.

* \[ \] **Sat (22:00–00:00):** Test the CI gate by intentionally breaking a prompt in a PR and watching GitHub Actions block it.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 18: Phase 3 Milestone

* \[ \] **Mon (22:00–00:00):** Perform a full error analysis on your 50+ evals; improve prompts/retrieval to boost score.

* \[ \] **Tue (22:00–00:00):** Document your "Before vs. After" eval metrics in the repository README.

* \[ \] **Wed (22:00–00:00):** Clean up Docker Compose profiles so Langfuse and evals run smoothly.

* \[ \] **Thu (22:00–00:00):** Write unit tests for guardrails and eval grading logic.

* \[ \] **Fri (22:00–00:00):** Tag release `v0.3.0-evals-guardrails` in Git.

* \[ \] **Sat (22:00–00:00):** Buffer day / catch up on any unfinished course videos.

* \[ \] **Sun (22:00–00:00):** Rest & celebrate Phase 3 completion!

# Phase 4: Generative UI, Caching & Cloud Deployment (Weeks 19–24)

**Primary Courses:** *Build Interactive Agents with Generative UI* (DeepLearning.AI), *Efficient Inference with SGLang*, *Deploy & Manage GenAI Models* (Google Cloud)

### Week 19: Generative UI Streaming

* \[ \] **Mon (22:00–00:00):** Course: *Build Interactive Agents with Generative UI* (Concepts & Protocols).

* \[ \] **Tue (22:00–00:00):** Upgrade Node.js streaming BFF (using Vercel AI SDK or typed SSE JSON intents) to emit UI component payloads.

* \[ \] **Wed (22:00–00:00):** Build React dynamic UI components: `QuoteSummaryCard`, `CustomerMetricsChart`, and `ComparisonTable`.

* \[ \] **Thu (22:00–00:00):** Wire the React chat stream to render these interactive components inline when triggered by the agent.

* \[ \] **Fri (22:00–00:00):** Allow users to interact with streamed components (e.g., adjust quote quantity) and sync state back to Symfony.

* \[ \] **Sat (22:00–00:00):** Polish loading skeletons and streaming transitions in React.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 20: Caching, Rate Limiting & Inference Optimization

* \[ \] **Mon (22:00–00:00):** Course: *Efficient Inference with SGLang* (KV cache, TTFT, latency/cost optimization).

* \[ \] **Tue (22:00–00:00):** Implement **Symfony RateLimiter** and Redis caching for frequent domain API lookups.

* \[ \] **Wed (22:00–00:00):** Implement semantic caching in Node.js (Redis + vector similarity) for repeated knowledge queries.

* \[ \] **Thu (22:00–00:00):** Configure **LiteLLM Proxy** in Node.js for fallback model routing (e.g., Gemini Flash → Gemini Pro / local fallback).

* \[ \] **Fri (22:00–00:00):** Measure Time-to-First-Token (TTFT) and p95 latency before and after caching.

* \[ \] **Sat (22:00–00:00):** Verify graceful degradation when primary LLM API is throttled or slow.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 21: Containerization & Cloud Deployment

* \[ \] **Mon (22:00–00:00):** Course: *Deploy and Manage Generative AI Models* (Google Cloud Run & Vertex AI).

* \[ \] **Tue (22:00–00:00):** Write production multi-stage `Dockerfile`s for Symfony (PHP-FPM + Nginx + Messenger), Node.js, and React.

* \[ \] **Wed (22:00–00:00):** Configure environment secrets, CORS, and health-check endpoints across all 3 services.

* \[ \] **Thu (22:00–00:00):** Deploy `/apps/ai-gateway` and `/apps/core-api` to Google Cloud Run (or your cloud VPS) + managed Postgres/Redis.

* \[ \] **Fri (22:00–00:00):** Deploy `/apps/web` (React) to Vercel / Cloudflare Pages and connect to live APIs.

* \[ \] **Sat (22:00–00:00):** Run smoke tests and verify live SSE streaming, MCP tools, and Langfuse tracing in production.

* \[ \] **Sun (22:00–00:00):** Weekly review & buffer.

### Week 22: Portfolio Polish & Technical Writing

* \[ \] **Mon (22:00–00:00):** Finalize the GitHub README: Problem statement, Architecture diagram, Tech Stack rationale (Symfony + Node + React).

* \[ \] **Tue (22:00–00:00):** Add a "Performance & Eval Report" section (TTFT, Recall@5, Eval Pass Rate, Cost per 1k requests).

* \[ \] **Wed (22:00–00:00):** Record a crisp 3-minute walkthrough video of the live deployed platform.

* \[ \] **Thu (22:00–00:00):** Write a short technical blog post (LinkedIn/Dev.to): *"Integrating AI Agents & MCP into a Production Symfony + React Stack"*.

* \[ \] **Fri (22:00–00:00):** Tag final release `v1.0.0-production` in Git.

* \[ \] **Sat (22:00–00:00):** Audit your GitHub profile—pin the flagship repo and clean up old demo repos.

* \[ \] **Sun (22:00–00:00):** Weekly review & rest.

### Week 23: Resume Reframing & AI System Design Prep

* \[ \] **Mon (22:00–00:00):** Update CV/Resume: Highlight AI Application Engineer metrics (TTFT, Eval Pass Rate, RAG Recall, MCP, Core Web Vitals).

* \[ \] **Tue (22:00–00:00):** Update LinkedIn headline, About section, and Featured projects with your live demo link.

* \[ \] **Wed (22:00–00:00):** System Design Practice 1: Design a multi-tenant Enterprise RAG system (chunking, RBAC, hybrid search).

* \[ \] **Thu (22:00–00:00):** System Design Practice 2: Design a reliable Agentic Workflow with HITL, MCP, and failure recovery.

* \[ \] **Fri (22:00–00:00):** System Design Practice 3: Design an AI Evaluation & Guardrails pipeline for a customer-facing app.

* \[ \] **Sat (22:00–00:00):** Practice explaining your Symfony + Node.js + React architecture tradeoffs aloud (10-minute mock walkthrough).

* \[ \] **Sun (22:00–00:00):** Weekly review & rest.

### Week 24: Interview Readiness & Job Applications

* \[ \] **Mon (22:00–00:00):** Curate a list of 20 target AI Application Engineer / Full-Stack AI Engineer roles.

* \[ \] **Tue (22:00–00:00):** Practice TypeScript + Python/PHP coding questions focused on async streaming, APIs, and data structures.

* \[ \] **Wed (22:00–00:00):** Submit first 5 tailored applications with your live demo & eval report attached.

* \[ \] **Thu (22:00–00:00):** Practice behavioral stories (handling hallucinations, debugging latency, cross-service architecture).

* \[ \] **Fri (22:00–00:00):** Submit next 5 tailored applications and reach out to 3 engineering managers/recruiters.

* \[ \] **Sat (22:00–00:00):** Full mock interview review and final tweaks to your portfolio.

* \[ \] **Sun (22:00–00:00):** Graduate from the 24-week roadmap!