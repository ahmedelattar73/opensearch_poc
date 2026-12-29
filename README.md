# PHP + OpenSearch Logging Test

A small local test. A PHP page writes one log entry to OpenSearch each time it is opened. OpenSearch Dashboards lets you look at the logs.

## Files

```
docker-compose.yml   # PHP, OpenSearch and Dashboards
index.php            # the page that writes the logs
```

## 1. Install

Install [Docker Desktop](https://www.docker.com/products/docker-desktop/) and start it. Check that it works:

```
docker --version
docker compose version
```

## 2. Run

In the project folder:

```
docker compose up -d
```

The first run downloads the images, so it can take a few minutes.

OpenSearch needs 30 to 60 seconds to start. Until then the page shows `failed (503)`. Reload it after a minute.

## 3. Open

| What | Link | Login |
|---|---|---|
| PHP page | http://localhost:8080 | none |
| OpenSearch | https://localhost:9200 | `admin` / `Test-Pass-123!` |
| Dashboards | http://localhost:5601 | `admin` / `Test-Pass-123!` |

The page should show `OpenSearch log: ok`. Every reload adds one log entry.

OpenSearch uses a self-signed certificate, so the browser shows a warning. This is expected for a local test.

## 4. See the logs in Dashboards

First time only, create the index pattern:

1. Open http://localhost:5601 and log in.
2. Go to **Dashboards Management** > **Index patterns** > **Create index pattern**.
3. Enter `app-logs*`, click **Next step**, choose `@timestamp` as the time field, then click **Create index pattern**.

Then open **Discover**, choose `app-logs*`, and set the time range (top right) to something like "Last 15 minutes".

## 5. Read the logs without Dashboards

```
curl -sk -u 'admin:Test-Pass-123!' 'https://localhost:9200/app-logs/_search?pretty'
```

## 6. Stop

```
docker compose down       # stop, keep the data
docker compose down -v    # stop and delete the data
```

