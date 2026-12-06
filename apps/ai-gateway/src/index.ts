import { serve } from "@hono/node-server";
import { Hono } from "hono";
const app = new Hono();
app.get("/health", (c) =>
  c.json({
    status: "ok",
    service: "ai-gateway",
  }),
);

const port = Number(process.env.PORT ?? 3001);
serve({ fetch: app.fetch, port }, (info) => {
  console.log(`ai-gateway listening on http://localhost:${info.port}`);
});
