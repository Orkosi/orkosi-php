<!-- Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit. -->

# Method reference

Every method of `orkosi/orkosi-php` 0.1.0, written from the Orkosi public API 1.12.0. The arguments are the values of the route in order, then `$body` (the JSON to send, as an array) and `$query` (the query parameters, as an array) where the route takes them. Every method returns the decoded JSON answer as an associative array, or `null` when the answer is empty.

## account

Sign up and identity

| Method                            | Route          | What it does                                         |
| --------------------------------- | -------------- | ---------------------------------------------------- |
| `$orkosi->account->signup($body)` | `POST /signup` | Create an account and get an API key                 |
| `$orkosi->account->me()`          | `GET /me`      | Who am I: workspace, plan, scopes and credit balance |

## products

The products (apps, sites, SaaS) of the workspace

| Method                                                         | Route                                    | What it does                                                                                          |
| -------------------------------------------------------------- | ---------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| `$orkosi->products->listProducts($query)`                      | `GET /products`                          | List products                                                                                         |
| `$orkosi->products->createProduct($body)`                      | `POST /products`                         | Create a product                                                                                      |
| `$orkosi->products->getProduct($id)`                           | `GET /products/{id}`                     | Get a product                                                                                         |
| `$orkosi->products->updateProduct($id, $body)`                 | `PATCH /products/{id}`                   | Rename, describe, pause, resume or archive a product                                                  |
| `$orkosi->products->archiveProduct($id)`                       | `DELETE /products/{id}`                  | Archive a product (nothing is deleted)                                                                |
| `$orkosi->products->getProductStatus($id)`                     | `GET /products/{id}/status`              | Status of a product: hosting environments, latest builds/deploys and tasks                            |
| `$orkosi->products->getProductAnalytics($id, $query)`          | `GET /products/{id}/analytics`           | Analytics of a product: visitors, visits, pageviews, bounce rate, visit duration and the chart        |
| `$orkosi->products->getProductAnalyticsBreakdown($id, $query)` | `GET /products/{id}/analytics/breakdown` | Analytics of a product grouped by one dimension (pages, sources, countries, devices, events…)         |
| `$orkosi->products->getProductRevenueSources($id, $query)`     | `GET /products/{id}/revenue-sources`     | Revenue of a product by source: which channel the visitors, sign-ups, customers and revenue came from |

## tasks

Work orders on a product; Orkosi builds them

| Method                                   | Route                     | What it does                                               |
| ---------------------------------------- | ------------------------- | ---------------------------------------------------------- |
| `$orkosi->tasks->listTasks($query)`      | `GET /tasks`              | List tasks                                                 |
| `$orkosi->tasks->createTask($body)`      | `POST /tasks`             | Create a task on a product                                 |
| `$orkosi->tasks->getTask($id)`           | `GET /tasks/{id}`         | Get a task                                                 |
| `$orkosi->tasks->updateTask($id, $body)` | `PATCH /tasks/{id}`       | Update a task                                              |
| `$orkosi->tasks->cancelTask($id)`        | `DELETE /tasks/{id}`      | Cancel a task (status cancelled)                           |
| `$orkosi->tasks->decideTask($id, $body)` | `POST /tasks/{id}/decide` | Approve, reject or answer a task that waits for the person |
| `$orkosi->tasks->getTaskReport($id)`     | `GET /tasks/{id}/report`  | The task report as Markdown                                |

## agents

| Method                                     | Route                 | What it does    |
| ------------------------------------------ | --------------------- | --------------- |
| `$orkosi->agents->listAgents($query)`      | `GET /agents`         | List agents     |
| `$orkosi->agents->createAgent($body)`      | `POST /agents`        | Create a agent  |
| `$orkosi->agents->getAgent($id)`           | `GET /agents/{id}`    | Get a agent     |
| `$orkosi->agents->updateAgent($id, $body)` | `PATCH /agents/{id}`  | Update a agent  |
| `$orkosi->agents->deleteAgent($id)`        | `DELETE /agents/{id}` | Archive a agent |

## templates

| Method                                           | Route                    | What it does       |
| ------------------------------------------------ | ------------------------ | ------------------ |
| `$orkosi->templates->listTemplates($query)`      | `GET /templates`         | List templates     |
| `$orkosi->templates->createTemplate($body)`      | `POST /templates`        | Create a template  |
| `$orkosi->templates->getTemplate($id)`           | `GET /templates/{id}`    | Get a template     |
| `$orkosi->templates->updateTemplate($id, $body)` | `PATCH /templates/{id}`  | Update a template  |
| `$orkosi->templates->deleteTemplate($id)`        | `DELETE /templates/{id}` | Archive a template |

## companies

| Method                                                  | Route                                     | What it does     |
| ------------------------------------------------------- | ----------------------------------------- | ---------------- |
| `$orkosi->companies->listCompanies($query)`             | `GET /companies`                          | List companies   |
| `$orkosi->companies->createCompany($body)`              | `POST /companies`                         | Create a company |
| `$orkosi->companies->getCompany($id)`                   | `GET /companies/{id}`                     | Get a company    |
| `$orkosi->companies->listCompanyMembers($id)`           | `GET /companies/{id}/members`             | List members     |
| `$orkosi->companies->addCompanyMember($id, $body)`      | `POST /companies/{id}/members`            | Add a member     |
| `$orkosi->companies->removeCompanyMember($id, $userId)` | `DELETE /companies/{id}/members/{userId}` | Remove a member  |

## protocols

| Method                                        | Route                      | What it does      |
| --------------------------------------------- | -------------------------- | ----------------- |
| `$orkosi->protocols->listProtocols($query)`   | `GET /protocols`           | List protocols    |
| `$orkosi->protocols->createProtocol($body)`   | `POST /protocols`          | Create a protocol |
| `$orkosi->protocols->getProtocol($id)`        | `GET /protocols/{id}`      | Get a protocol    |
| `$orkosi->protocols->runProtocol($id, $body)` | `POST /protocols/{id}/run` | Run a protocol    |

## runs

| Method                            | Route            | What it does     |
| --------------------------------- | ---------------- | ---------------- |
| `$orkosi->runs->listRuns($query)` | `GET /runs`      | List agent runs  |
| `$orkosi->runs->getRun($id)`      | `GET /runs/{id}` | Get an agent run |

## billing

| Method                                       | Route                        | What it does                                              |
| -------------------------------------------- | ---------------------------- | --------------------------------------------------------- |
| `$orkosi->billing->costs()`                  | `GET /costs`                 | Spend summary of the workspace                            |
| `$orkosi->billing->getCredits()`             | `GET /credits`               | Credit balance of the workspace                           |
| `$orkosi->billing->getCreditsLedger($query)` | `GET /credits/ledger`        | Credit charges of the last days, per task                 |
| `$orkosi->billing->createPaymentLink($body)` | `POST /billing/payment-link` | A payment link for the person: the plan, or a credit pack |

## workspace

The actions of the Orkosi assistant, for an assistant you bring

| Method                                               | Route                      | What it does                                             |
| ---------------------------------------------------- | -------------------------- | -------------------------------------------------------- |
| `$orkosi->workspace->listActions()`                  | `GET /actions`             | The actions of the Orkosi assistant this key can run     |
| `$orkosi->workspace->runAction($name, $body)`        | `POST /actions/{name}`     | Run one action of the Orkosi assistant for the workspace |
| `$orkosi->workspace->decideConfirmation($id, $body)` | `POST /confirmations/{id}` | Send the answer of the person to a proposed change       |

## tools

Free utilities that run without credits: SEO, text, data, developer, business

| Method                                              | Route                    | What it does                                             |
| --------------------------------------------------- | ------------------------ | -------------------------------------------------------- |
| `$orkosi->tools->listFreeTools($query)`             | `GET /tools`             | The free tools an agent can run, with their input schema |
| `$orkosi->tools->runFreeTool($slug, $body, $query)` | `POST /tools/{slug}/run` | Run one free tool                                        |

## social

Social publishing: write, schedule and publish posts on the connected accounts

| Method                                          | Route                             | What it does                                                                     |
| ----------------------------------------------- | --------------------------------- | -------------------------------------------------------------------------------- |
| `$orkosi->social->listSocialAccounts()`         | `GET /social/accounts`            | The social accounts connected to the workspace                                   |
| `$orkosi->social->listSocialPlatforms()`        | `GET /social/platforms`           | Every network a post can go to and what a post may contain on it                 |
| `$orkosi->social->getSocialCapabilities()`      | `GET /social/capabilities`        | Which networks take a first comment or a thread, and the limits of a thread part |
| `$orkosi->social->listSocialPosts($query)`      | `GET /social/posts`               | The posts of the workspace, newest first                                         |
| `$orkosi->social->createSocialPost($body)`      | `POST /social/posts`              | Create a post: a draft, a scheduled post, or published now                       |
| `$orkosi->social->getSocialPost($id)`           | `GET /social/posts/{id}`          | One post with its outcome on each network                                        |
| `$orkosi->social->updateSocialPost($id, $body)` | `PATCH /social/posts/{id}`        | Edit or (re)schedule a draft, scheduled or failed post                           |
| `$orkosi->social->deleteSocialPost($id)`        | `DELETE /social/posts/{id}`       | Remove a post from the workspace                                                 |
| `$orkosi->social->publishSocialPost($id)`       | `POST /social/posts/{id}/publish` | Publish a post now                                                               |
| `$orkosi->social->cancelSocialPost($id)`        | `POST /social/posts/{id}/cancel`  | Cancel a draft, scheduled or failed post                                         |
| `$orkosi->social->getSocialPostMetrics($id)`    | `GET /social/posts/{id}/metrics`  | What the networks report for a published post                                    |
| `$orkosi->social->getSocialAnalytics($query)`   | `GET /social/analytics`           | Followers and reach per account, and the posts that did best                     |
| `$orkosi->social->createConnectHandover($body)` | `POST /connect/handover`          | A link the person opens to connect a social account, an ad account or an app     |
| `$orkosi->social->listConnectLinks($query)`     | `GET /connect/links`              | The newest connect links of the workspace                                        |
| `$orkosi->social->createConnectLink($body)`     | `POST /connect/links`             | Make a single-use link where one of your users connects a social account         |
| `$orkosi->social->getConnectLink($id)`          | `GET /connect/links/{id}`         | One connect link: its state, and the connected account once it completed         |
| `$orkosi->social->revokeConnectLink($id)`       | `DELETE /connect/links/{id}`      | Revoke a connect link that has not finished                                      |

## ads

Ads: campaigns, ad sets, ads and creatives, put live on Meta

| Method                                            | Route                                       | What it does                                                                     |
| ------------------------------------------------- | ------------------------------------------- | -------------------------------------------------------------------------------- |
| `$orkosi->ads->listAdAccounts()`                  | `GET /ads/accounts`                         | The ad accounts a campaign can run on                                            |
| `$orkosi->ads->listAdObjectives()`                | `GET /ads/objectives`                       | The objectives a campaign can have                                               |
| `$orkosi->ads->searchAdTargeting($query)`         | `GET /ads/targeting/search`                 | Find interests or places to target                                               |
| `$orkosi->ads->listAdCampaigns($query)`           | `GET /ads/campaigns`                        | The campaigns of the workspace, newest first                                     |
| `$orkosi->ads->createAdCampaign($body)`           | `POST /ads/campaigns`                       | Create a campaign as a draft                                                     |
| `$orkosi->ads->getAdCampaign($id)`                | `GET /ads/campaigns/{id}`                   | One campaign with its ad sets and ads                                            |
| `$orkosi->ads->updateAdCampaign($id, $body)`      | `PATCH /ads/campaigns/{id}`                 | Change a campaign                                                                |
| `$orkosi->ads->deleteAdCampaign($id)`             | `DELETE /ads/campaigns/{id}`                | Remove a campaign                                                                |
| `$orkosi->ads->publishAdCampaign($id, $body)`     | `POST /ads/campaigns/{id}/publish`          | Put a campaign live on Meta: real spend starts                                   |
| `$orkosi->ads->pauseAdCampaign($id)`              | `POST /ads/campaigns/{id}/pause`            | Pause a live campaign: the spend stops                                           |
| `$orkosi->ads->resumeAdCampaign($id, $body)`      | `POST /ads/campaigns/{id}/resume`           | Resume a paused campaign: the spend starts again                                 |
| `$orkosi->ads->getAdCampaignMetrics($id, $query)` | `GET /ads/campaigns/{id}/metrics`           | Impressions, reach, clicks, conversions and spend of a campaign                  |
| `$orkosi->ads->listAdSets($id)`                   | `GET /ads/campaigns/{id}/adsets`            | The ad sets of a campaign                                                        |
| `$orkosi->ads->createAdSet($id, $body)`           | `POST /ads/campaigns/{id}/adsets`           | Add an ad set: an audience and its budget                                        |
| `$orkosi->ads->updateAdSet($id, $setId, $body)`   | `PATCH /ads/campaigns/{id}/adsets/{setId}`  | Change an ad set                                                                 |
| `$orkosi->ads->deleteAdSet($id, $setId)`          | `DELETE /ads/campaigns/{id}/adsets/{setId}` | Remove an ad set                                                                 |
| `$orkosi->ads->listAds($id)`                      | `GET /ads/campaigns/{id}/ads`               | The ads of a campaign                                                            |
| `$orkosi->ads->createAd($id, $body)`              | `POST /ads/campaigns/{id}/ads`              | Add an ad: a creative shown to an ad set                                         |
| `$orkosi->ads->updateAd($id, $adId, $body)`       | `PATCH /ads/campaigns/{id}/ads/{adId}`      | Change an ad                                                                     |
| `$orkosi->ads->deleteAd($id, $adId)`              | `DELETE /ads/campaigns/{id}/ads/{adId}`     | Remove an ad                                                                     |
| `$orkosi->ads->listAdCreatives($query)`           | `GET /ads/creatives`                        | The creatives of the workspace: the text and picture of an ad                    |
| `$orkosi->ads->createAdCreative($body)`           | `POST /ads/creatives`                       | Add a creative from text and a picture or video you already have                 |
| `$orkosi->ads->getAdCreative($id)`                | `GET /ads/creatives/{id}`                   | One creative                                                                     |
| `$orkosi->ads->updateAdCreative($id, $body)`      | `PATCH /ads/creatives/{id}`                 | Change a creative                                                                |
| `$orkosi->ads->deleteAdCreative($id)`             | `DELETE /ads/creatives/{id}`                | Remove a creative                                                                |
| `$orkosi->ads->getAdsOverview($query)`            | `GET /ads/metrics/overview`                 | Every campaign added up: totals, the daily series and the campaigns              |
| `$orkosi->ads->getAdsBudget($query)`              | `GET /ads/budget`                           | Pacing per campaign: budget, spent, share of the cap, projected spend and alerts |

## radar

Brand radar: what is said about a business on the web, Reddit, X and elsewhere, which mentions are harmful, and who is behind each website

| Method                                                | Route                               | What it does                                                    |
| ----------------------------------------------------- | ----------------------------------- | --------------------------------------------------------------- |
| `$orkosi->radar->getBrandRadar($query)`               | `GET /radar`                        | The brand radar of one product                                  |
| `$orkosi->radar->saveBrandRadarMonitor($body)`        | `PUT /radar/monitor`                | Set the brand radar up for a product, or change what it watches |
| `$orkosi->radar->listBrandRadarMonitors()`            | `GET /radar/monitors`               | Every monitor of the workspace                                  |
| `$orkosi->radar->getBrandRadarMonitor($id)`           | `GET /radar/monitors/{id}`          | One monitor: figures, last scans, the watched website           |
| `$orkosi->radar->listBrandRadarScans($id)`            | `GET /radar/monitors/{id}/scans`    | The last scans of a monitor                                     |
| `$orkosi->radar->startBrandRadarScan($id)`            | `POST /radar/monitors/{id}/scans`   | Start a scan now                                                |
| `$orkosi->radar->listBrandRadarMentions($id, $query)` | `GET /radar/monitors/{id}/mentions` | The mentions a monitor holds                                    |
| `$orkosi->radar->getBrandRadarOwnSite($id, $query)`   | `GET /radar/monitors/{id}/site`     | What the watched website shows to the outside                   |
| `$orkosi->radar->getBrandRadarMention($id, $query)`   | `GET /radar/mentions/{id}`          | One mention with what is known about its website                |
| `$orkosi->radar->updateBrandRadarMention($id, $body)` | `PATCH /radar/mentions/{id}`        | Mark a mention reviewed, dismissed or new again                 |
| `$orkosi->radar->createBrandRadarMentionTask($id)`    | `POST /radar/mentions/{id}/task`    | Hand a mention to the product’s agents as a task                |

## bookings

The appointment book of a product: services, team, free times, appointments and clients

| Method                                                            | Route                                     | What it does                                                           |
| ----------------------------------------------------------------- | ----------------------------------------- | ---------------------------------------------------------------------- |
| `$orkosi->bookings->listBookingServices($query)`                  | `GET /bookings/services`                  | The services that can be booked                                        |
| `$orkosi->bookings->listBookingStaff($query)`                     | `GET /bookings/staff`                     | The team members that can be given an appointment                      |
| `$orkosi->bookings->getBookingAvailability($query)`               | `GET /bookings/availability`              | The free times of a service, day by day                                |
| `$orkosi->bookings->listBookingAppointments($query)`              | `GET /bookings/appointments`              | The appointments, by start time                                        |
| `$orkosi->bookings->createBookingAppointment($body, $query)`      | `POST /bookings/appointments`             | Book a client into a free time                                         |
| `$orkosi->bookings->getBookingAppointment($id, $query)`           | `GET /bookings/appointments/{id}`         | One appointment, by its id or its reference code                       |
| `$orkosi->bookings->updateBookingAppointment($id, $body, $query)` | `PATCH /bookings/appointments/{id}`       | Move an appointment, hand it to someone else, mark it or edit its note |
| `$orkosi->bookings->cancelBookingAppointment($id, $body, $query)` | `POST /bookings/appointments/{id}/cancel` | Cancel an appointment                                                  |
| `$orkosi->bookings->listBookingClients($query)`                   | `GET /bookings/clients`                   | The clients of the business, by name                                   |

## mcp

Model Context Protocol transport

| Method                     | Route       | What it does                                                          |
| -------------------------- | ----------- | --------------------------------------------------------------------- |
| `$orkosi->mcp->mcpInfo()`  | `GET /mcp`  | Transport note: this server answers POST only (no server-sent events) |
| `$orkosi->mcp->mcp($body)` | `POST /mcp` | Model Context Protocol endpoint (Streamable HTTP, stateless)          |

## meta

| Method                     | Route               | What it does  |
| -------------------------- | ------------------- | ------------- |
| `$orkosi->meta->openapi()` | `GET /openapi.json` | This document |
| `$orkosi->meta->health()`  | `GET /health`       | API health    |
