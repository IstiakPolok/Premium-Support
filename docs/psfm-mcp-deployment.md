# PSFM Secure MCP Server Deployment

## Production Endpoint

- Required URL: `https://mcp.premium-sa.com/sse`
- Message endpoint: `https://mcp.premium-sa.com/sse/message`
- Protected resource metadata: `https://mcp.premium-sa.com/.well-known/oauth-protected-resource`
- Transport: legacy MCP SSE with JSON-RPC message delivery
- Authentication: bearer token now; OAuth-ready protected resource metadata is available for a future identity-provider integration

## DNS Configuration

Create one DNS record for the active VPS/server:

| Type | Name | Value | Notes |
| --- | --- | --- | --- |
| `A` | `mcp` | `<ACTIVE_SERVER_IPV4>` | Use the same VPS IP that serves the Laravel app, or the dedicated MCP VPS IP. |
| `AAAA` | `mcp` | `<ACTIVE_SERVER_IPV6>` | Optional, only if IPv6 is configured on the VPS. |

If the hosting provider requires a canonical host instead of an IP, use:

| Type | Name | Value |
| --- | --- | --- |
| `CNAME` | `mcp` | `<ACTIVE_SERVER_HOSTNAME>` |

## SSL Configuration

Issue HTTPS for `mcp.premium-sa.com` after DNS resolves to the VPS:

```bash
sudo certbot --nginx -d mcp.premium-sa.com
sudo systemctl reload nginx
```

For Apache:

```bash
sudo certbot --apache -d mcp.premium-sa.com
sudo systemctl reload apache2
```

## Laravel Environment

Add these values to the live `.env`:

```env
PSFM_MCP_ENABLED=true
PSFM_MCP_PUBLIC_ORIGIN=https://mcp.premium-sa.com
PSFM_MCP_BEARER_TOKEN=<GENERATE_A_64_CHARACTER_RANDOM_TOKEN>
PSFM_MCP_RATE_LIMIT_PER_MINUTE=60
PSFM_MCP_SESSION_TTL_SECONDS=300
PSFM_MCP_SSE_STREAM_SECONDS=240
PSFM_MCP_AUTHORIZATION_SERVERS=
```

Generate the token on the server:

```bash
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Then clear cached configuration:

```bash
php artisan config:clear
php artisan route:clear
php artisan optimize
```

## Approved Tool Surface

Only these tools are exposed:

| Tool | Purpose | Write Access |
| --- | --- | --- |
| `website_seo_page_analysis` | Analyze PSFM service, blog, location, or custom page SEO | No |
| `lead_inquiry_reading` | Read recent contact and service booking inquiries | No |
| `quotation_draft_generation` | Generate quotation draft text | No |
| `hr_candidate_filtering` | Filter candidate applications | No |
| `operations_schedule_reading` | Read service booking demand signals | No |
| `seo_task_planning` | Create SEO execution plans | No |
| `backlink_outreach_planning` | Create safe backlink outreach plans | No |

The MCP layer does not expose server files, database credentials, unrestricted admin actions, destructive actions, shell access, cache clearing, user management, or database writes.

## Nginx Notes

For SSE, disable proxy buffering on the MCP location if Nginx proxies to PHP-FPM or an upstream service:

```nginx
server {
    server_name mcp.premium-sa.com;
    root /var/www/premium-sa.com/public;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_read_timeout 300;
        fastcgi_buffering off;
    }

    location /sse {
        try_files $uri /index.php?$query_string;
        proxy_buffering off;
        add_header X-Accel-Buffering no;
    }
}
```

## VPS Proxy Panel Notes

If the VPS control panel provides a "Proxy Server" form:

- Prefer adding `mcp.premium-sa.com` as its own domain/subdomain first.
- Proxy the entire `mcp.premium-sa.com` domain to the Laravel backend port by leaving the path blank if the panel allows it.
- If the panel requires a path, it must start with `/`.
- Do not proxy only `/sse` unless the panel also allows the related paths below:
  - `/sse`
  - `/sse/message`
  - `/.well-known/oauth-protected-resource`
- Use the port where the Laravel app is actually running, for example `8000` or another configured application port. If Apache/Nginx/PHP-FPM serves Laravel directly, a separate proxy rule may not be required.

## ChatGPT Custom App Setup

1. Enable Developer Mode in ChatGPT Apps settings.
2. Create a new app from a remote MCP server.
3. Enter MCP URL: `https://mcp.premium-sa.com/sse`.
4. Configure authentication:
   - Bearer header value: `Authorization: Bearer <PSFM_MCP_BEARER_TOKEN>`.
   - If the ChatGPT workspace requires OAuth only, connect an OAuth 2.1 identity provider and set `PSFM_MCP_AUTHORIZATION_SERVERS` to the issuer URL.
5. Refresh the app after deployment so ChatGPT reloads tool descriptors.
6. Keep only the seven approved tools enabled.

## Testing Checklist

- DNS resolves: `mcp.premium-sa.com` points to the active VPS/server.
- HTTPS is valid: certificate covers `mcp.premium-sa.com`.
- Unauthenticated `/sse` returns `401`.
- Authenticated `/sse` returns an SSE `endpoint` event.
- Authenticated JSON-RPC `initialize` returns server metadata.
- Authenticated `tools/list` returns exactly seven approved PSFM tools.
- Tool calls are read-only and return business-ready structured content.
- Rate limiting returns `429` after configured threshold.
- Logs include request metadata but not raw bearer tokens or database passwords.
- Laravel `.env`, storage files, admin actions, and destructive operations are not exposed.
