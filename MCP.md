# Codepoints.net Unicode API MCP server

Codepoints.net Unicode API is available as a hosted [Model Context Protocol](https://modelcontextprotocol.io) (MCP)
server, so AI agents such as Claude, ChatGPT, Cursor and VS Code can call it as tools.

| | |
| --- | --- |
| Server URL | `https://app.getelva.ai/mcp/elvademo/codepointsnet-unicode-api` |
| Install page | https://app.getelva.ai/mcp/elvademo/codepointsnet-unicode-api/install |
| Tools | 11, one per operation in [`openapi.yml`](openapi.yml) |
| Calls | `https://codepoints.net/api/v1` |
| Authentication | None, the API is public. |

## Install

**[Open the install page](https://app.getelva.ai/mcp/elvademo/codepointsnet-unicode-api/install)** for step-by-step setup in Claude, ChatGPT,
Cursor, VS Code and other clients, or use one of the options below.

[![Install in Cursor](https://cursor.com/deeplink/mcp-install-dark.svg)](https://cursor.com/en/install-mcp?name=Codepoints.net%20Unicode%20API&config=eyJ1cmwiOiJodHRwczovL2FwcC5nZXRlbHZhLmFpL21jcC9lbHZhZGVtby9jb2RlcG9pbnRzbmV0LXVuaWNvZGUtYXBpIn0%3D)
[![Install in VS Code](https://img.shields.io/badge/VS_Code-Install_MCP-0098FF?logo=visualstudiocode&logoColor=white)](https://insiders.vscode.dev/redirect/mcp/install?name=codepointsnet-unicode-api&config=%7B%22type%22%3A%22http%22%2C%22url%22%3A%22https%3A%2F%2Fapp.getelva.ai%2Fmcp%2Felvademo%2Fcodepointsnet-unicode-api%22%7D)

### Claude Code

```bash
claude mcp add --transport http codepointsnet-unicode-api https://app.getelva.ai/mcp/elvademo/codepointsnet-unicode-api
```

### Claude (claude.ai and Claude Desktop)

Settings → Connectors → **Add custom connector**, then paste the server URL.

### ChatGPT

Settings → Apps & Connectors → Advanced settings → turn on **Developer mode**, then
**Create** a connector and paste the server URL.

### Any other MCP client

```json
{
  "mcpServers": {
    "codepointsnet-unicode-api": {
      "url": "https://app.getelva.ai/mcp/elvademo/codepointsnet-unicode-api"
    }
  }
}
```

---

Generated from this repository's OpenAPI spec and hosted by [Elva](https://getelva.ai?utm_source=github&utm_medium=Codepoints/Codepoints.net&utm_campaign=githubprs).
