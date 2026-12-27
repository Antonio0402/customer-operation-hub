# Use vector(768) and Generated tsvector Columns Owned by Core API

`document_chunk` stores semantic embeddings as `vector(768)` (nullable until async ingestion completes)
with an `HNSW (vector_cosine_ops)` index, and full-text tokens as a PostgreSQL
`GENERATED ALWAYS AS (to_tsvector('english', content)) STORED` `tsvector` column with a `GIN` index.
We chose `768` dimensions to match Gemini `outputDimensionality: 768` while staying well under pgvector's
2000-dimension HNSW cap on `vector` and reducing storage 4x vs `3072`.
Both columns are added via raw SQL in `App\Migrations` rather than Doctrine ORM properties to avoid
extra DBAL dependencies; `core-api` writes embeddings via DBAL SQL and `ai-gateway` only reads them.
Future `doctrine:migrations:diff` outputs must be reviewed so these DB-managed columns are not dropped.