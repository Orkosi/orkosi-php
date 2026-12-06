<?php

// Generated from the Orkosi public API by scripts/public-sdk in the Orkosi platform repository. Do not edit.

declare(strict_types=1);

namespace Orkosi;

use Orkosi\Resources\Account;
use Orkosi\Resources\Ads;
use Orkosi\Resources\Agents;
use Orkosi\Resources\Billing;
use Orkosi\Resources\Bookings;
use Orkosi\Resources\Companies;
use Orkosi\Resources\Mcp;
use Orkosi\Resources\Meta;
use Orkosi\Resources\Products;
use Orkosi\Resources\Protocols;
use Orkosi\Resources\Radar;
use Orkosi\Resources\Runs;
use Orkosi\Resources\Social;
use Orkosi\Resources\Tasks;
use Orkosi\Resources\Templates;
use Orkosi\Resources\Tools;
use Orkosi\Resources\Workspace;

/**
 * The areas of the API on the client: one property per tag of the API document.
 */
trait Areas
{
    /**
     * Sign up and identity
     */
    public readonly Account $account;

    /**
     * The products (apps, sites, SaaS) of the workspace
     */
    public readonly Products $products;

    /**
     * Work orders on a product; Orkosi builds them
     */
    public readonly Tasks $tasks;

    /**
     * The agents area of the API
     */
    public readonly Agents $agents;

    /**
     * The templates area of the API
     */
    public readonly Templates $templates;

    /**
     * The companies area of the API
     */
    public readonly Companies $companies;

    /**
     * The protocols area of the API
     */
    public readonly Protocols $protocols;

    /**
     * The runs area of the API
     */
    public readonly Runs $runs;

    /**
     * The billing area of the API
     */
    public readonly Billing $billing;

    /**
     * The actions of the Orkosi assistant, for an assistant you bring
     */
    public readonly Workspace $workspace;

    /**
     * Free utilities that run without credits: SEO, text, data, developer, business
     */
    public readonly Tools $tools;

    /**
     * Social publishing: write, schedule and publish posts on the connected accounts
     */
    public readonly Social $social;

    /**
     * Ads: campaigns, ad sets, ads and creatives, put live on Meta
     */
    public readonly Ads $ads;

    /**
     * Brand radar: what is said about a business on the web, Reddit, X and elsewhere, which mentions are harmful, and
     * who is behind each website
     */
    public readonly Radar $radar;

    /**
     * The appointment book of a product: services, team, free times, appointments and clients
     */
    public readonly Bookings $bookings;

    /**
     * Model Context Protocol transport
     */
    public readonly Mcp $mcp;

    /**
     * The meta area of the API
     */
    public readonly Meta $meta;

    private function createAreas(): void
    {
        $this->account = new Account($this);
        $this->products = new Products($this);
        $this->tasks = new Tasks($this);
        $this->agents = new Agents($this);
        $this->templates = new Templates($this);
        $this->companies = new Companies($this);
        $this->protocols = new Protocols($this);
        $this->runs = new Runs($this);
        $this->billing = new Billing($this);
        $this->workspace = new Workspace($this);
        $this->tools = new Tools($this);
        $this->social = new Social($this);
        $this->ads = new Ads($this);
        $this->radar = new Radar($this);
        $this->bookings = new Bookings($this);
        $this->mcp = new Mcp($this);
        $this->meta = new Meta($this);
    }
}
