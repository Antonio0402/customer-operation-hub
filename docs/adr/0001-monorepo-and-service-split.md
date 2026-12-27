# Split Core API (Symfony) and AI Gateway (Node.js) in One Monorepo                  
We organize the platform as a polyglot monorepo (`/apps/core-api`, `/apps/ai-gateway`, `/apps/web`) where      
Symfony (`core-api`) is the sole System of Record owning all database migrations, domain rules, RBAC, and      
writes, while Node.js (`ai-gateway`) owns SSE streaming, hybrid retrieval, MCP tools, and agent orchestration. 
In Phase 1, `ai-gateway` has read-only PostgreSQL access for hybrid search (`pgvector` + `tsvector`) and must  
never write directly to tables owned by `core-api`. This keeps AI SDKs and non-blocking streaming out of PHP   
controllers while preventing agent mutations from bypassing Symfony domain validation.