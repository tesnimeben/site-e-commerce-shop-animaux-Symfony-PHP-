<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* animal/index.html.twig */
class __TwigTemplate_019cbd18070db4bfef777dc3fa7215f9f390d991457805f393778130bef4e318 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "animal/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "animal/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Dashboard Admin - HayawenTN";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 5
    public function block_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 6
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
<style>
    .page-header {
        background: linear-gradient(135deg, #1F734F 0%, #1B815C 100%);
        padding: 40px 20px;
        margin-bottom: 40px;
        text-align: center;
        color: white;
    }

    .page-header h1 {
        font-size: 36px;
        margin: 0;
        font-weight: bold;
    }

    .container-page {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        gap: 30px;
    }

    /* SIDEBAR */
    .sidebar {
        width: 250px;
        flex-shrink: 0;
    }

    .sidebar-section {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .sidebar-section h3 {
        font-size: 18px;
        margin-bottom: 15px;
        color: #1F734F;
        font-weight: bold;
        text-transform: uppercase;
    }

    .filter-group {
        margin-bottom: 15px;
    }

    .filter-group label {
        display: flex;
        align-items: center;
        padding: 8px 0;
        cursor: pointer;
        color: #484848;
        transition: color 0.3s;
    }

    .filter-group label:hover {
        color: #1F734F;
    }

    .filter-group input[type=\"checkbox\"] {
        margin-right: 10px;
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .filter-count {
        margin-left: auto;
        color: #999;
        font-size: 14px;
    }

    .price-inputs {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .price-inputs input {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    /* MAIN CONTENT */
    .main-content-page {
        flex: 1;
    }

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 15px 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .toolbar-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .toolbar-left label {
        font-weight: 600;
        color: #484848;
    }

    .toolbar-left select {
        padding: 8px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
    }

    .view-toggle {
        display: flex;
        gap: 10px;
    }

    .view-btn {
        width: 40px;
        height: 40px;
        border: 2px solid #ddd;
        background: white;
        border-radius: 5px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .view-btn.active {
        background: #EF7C12;
        border-color: #EF7C12;
        color: white;
    }

    .view-btn:hover {
        border-color: #EF7C12;
    }

    /* PRODUCTS GRID */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .product-badges {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        color: white;
        text-transform: uppercase;
    }

    .badge-new {
        background-color: #EF7C12;
    }

    .badge-promo {
        background-color: #E74C3C;
    }

    .product-image {
        width: 100%;
        height: 250px;
        overflow: hidden;
        background: #f5f5f5;
        position: relative;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-info {
        padding: 20px;
    }

    .product-category {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .product-name {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
        min-height: 44px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 12px;
    }

    .stars {
        color: #FFD700;
        font-size: 14px;
    }

    .product-price {
        font-size: 24px;
        font-weight: bold;
        color: #EF7C12;
        margin-bottom: 15px;
    }

    .product-price .currency {
        font-size: 16px;
    }

    .old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 16px;
        margin-left: 10px;
    }

    .product-actions {
        display: flex;
        gap: 10px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .action-btn {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.3s;
        background: white;
        color: #484848;
        border: 2px solid #ddd;
    }

    .action-btn:hover {
        transform: scale(1.05);
    }

    .btn-cart {
        flex: 3;
        background: #EF7C12;
        color: white;
        border-color: #EF7C12;
        font-weight: 600;
    }

    .btn-cart:hover {
        background: #d66d0f;
    }

    .btn-wishlist:hover,
    .btn-compare:hover,
    .btn-view:hover {
        color: #EF7C12;
        border-color: #EF7C12;
    }

    .stock-status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .in-stock {
        background: #D4EDDA;
        color: #155724;
    }

    .low-stock {
        background: #FFF3CD;
        color: #856404;
    }

    .out-stock {
        background: #F8D7DA;
        color: #721C24;
    }

    .no-products {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .no-products i {
        font-size: 80px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .no-products h3 {
        font-size: 24px;
        color: #484848;
        margin-bottom: 10px;
    }

    .no-products p {
        color: #999;
    }

    @media (max-width: 1024px) {
        .container-page {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
        }

        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .toolbar {
            flex-direction: column;
            gap: 15px;
        }
    }

    @media (max-width: 480px) {
        .products-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 402
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 403
        yield "<div class=\"page-header\">
    <h1>🐾 Nos Animaux Disponibles</h1>
</div>

<div class=\"container-page\">
    <!-- SIDEBAR -->
    <aside class=\"sidebar\">
        <div class=\"sidebar-section\">
            <h3>Catégories</h3>
            <div class=\"filter-group\">
                <label>
                    <input type=\"checkbox\" name=\"type\" value=\"chien\">
                    Chien
                    <span class=\"filter-count\">(12)</span>
                </label>
                <label>
                    <input type=\"checkbox\" name=\"type\" value=\"chat\">
                    Chat
                    <span class=\"filter-count\">(8)</span>
                </label>
                <label>
                    <input type=\"checkbox\" name=\"type\" value=\"lapin\">
                    Lapin
                    <span class=\"filter-count\">(5)</span>
                </label>
                <label>
                    <input type=\"checkbox\" name=\"type\" value=\"hamster\">
                    Hamster
                    <span class=\"filter-count\">(3)</span>
                </label>
            </div>
        </div>

        <div class=\"sidebar-section\">
            <h3>Prix</h3>
            <div class=\"price-inputs\">
                <input type=\"number\" placeholder=\"Min\" min=\"0\">
                <input type=\"number\" placeholder=\"Max\" min=\"0\">
            </div>
        </div>

        <div class=\"sidebar-section\">
            <h3>Top Ventes</h3>
            <div class=\"filter-group\">
                <label>
                    <input type=\"checkbox\" name=\"bestseller\">
                    Meilleures ventes
                </label>
                <label>
                    <input type=\"checkbox\" name=\"new\">
                    Nouveautés
                </label>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class=\"main-content-page\">
        <div class=\"toolbar\">
            <div class=\"toolbar-left\">
                <label>TRIER PAR:</label>
                <select>
                    <option value=\"popularite\">Popularité</option>
                    <option value=\"prix-asc\">Prix croissant</option>
                    <option value=\"prix-desc\">Prix décroissant</option>
                    <option value=\"nom\">Nom (A-Z)</option>
                </select>
            </div>
            <div class=\"view-toggle\">
                <button class=\"view-btn active\" title=\"Grille\">
                    <i class=\"fas fa-th\"></i>
                </button>
                <button class=\"view-btn\" title=\"Liste\">
                    <i class=\"fas fa-list\"></i>
                </button>
            </div>
        </div>

        ";
        // line 481
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["animaux"]) || array_key_exists("animaux", $context) ? $context["animaux"] : (function () { throw new RuntimeError('Variable "animaux" does not exist.', 481, $this->source); })()))) {
            // line 482
            yield "            <div class=\"no-products\">
                <i class=\"fas fa-paw\"></i>
                <h3>Aucun animal disponible</h3>
                <p>Revenez bientôt pour découvrir nos adorables compagnons !</p>
            </div>
        ";
        } else {
            // line 488
            yield "            <div class=\"products-grid\">
                ";
            // line 489
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["animaux"]) || array_key_exists("animaux", $context) ? $context["animaux"] : (function () { throw new RuntimeError('Variable "animaux" does not exist.', 489, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["animal"]) {
                // line 490
                yield "                <div class=\"product-card\">
                    <div class=\"product-badges\">
                        <span class=\"badge badge-new\">NEW</span>
                    </div>
                    
                    <div class=\"product-image\">
                        ";
                // line 496
                if (CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "image", [], "any", false, false, false, 496)) {
                    // line 497
                    yield "                            <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("image/Animaux/" . CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "image", [], "any", false, false, false, 497))), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "nom", [], "any", false, false, false, 497), "html", null, true);
                    yield "\">
                        ";
                } else {
                    // line 499
                    yield "                            <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Animaux/chien1.png"), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "nom", [], "any", false, false, false, 499), "html", null, true);
                    yield "\">
                        ";
                }
                // line 501
                yield "                    </div>

                    <div class=\"product-info\">
                        <div class=\"product-category\">";
                // line 504
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "type", [], "any", false, false, false, 504), "html", null, true);
                yield "</div>
                        <h3 class=\"product-name\">";
                // line 505
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "nom", [], "any", false, false, false, 505), "html", null, true);
                yield "</h3>
                        
                        <div class=\"product-rating\">
                            <span class=\"stars\">★★★★★</span>
                        </div>

                        ";
                // line 511
                if ((1 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "stock", [], "any", false, false, false, 511), 0))) {
                    // line 512
                    yield "                            ";
                    if ((0 >= CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "stock", [], "any", false, false, false, 512), 5))) {
                        // line 513
                        yield "                                <span class=\"stock-status low-stock\">Stock limité (";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "stock", [], "any", false, false, false, 513), "html", null, true);
                        yield ")</span>
                            ";
                    } else {
                        // line 515
                        yield "                                <span class=\"stock-status in-stock\">En stock</span>
                            ";
                    }
                    // line 517
                    yield "                        ";
                } else {
                    // line 518
                    yield "                            <span class=\"stock-status out-stock\">Rupture de stock</span>
                        ";
                }
                // line 520
                yield "
                        <div class=\"product-price\">
                            ";
                // line 522
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "prix", [], "any", false, false, false, 522), 3, ".", " "), "html", null, true);
                yield " <span class=\"currency\">DT</span>
                        </div>

                        <div class=\"product-actions\">
                            <button class=\"action-btn btn-wishlist\" title=\"Favoris\">
                                <i class=\"fas fa-heart\"></i>
                            </button>
                            <button class=\"action-btn btn-cart\">
                                <i class=\"fas fa-shopping-cart\"></i> Ajouter
                            </button>
                            <button class=\"action-btn btn-view\" title=\"Voir\">
                                <i class=\"fas fa-eye\"></i>
                            </button>
                        </div>
                    </div>
                </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['animal'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 539
            yield "            </div>
        ";
        }
        // line 541
        yield "    </div>
</div>
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "animal/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  680 => 541,  676 => 539,  653 => 522,  649 => 520,  645 => 518,  642 => 517,  638 => 515,  632 => 513,  629 => 512,  627 => 511,  618 => 505,  614 => 504,  609 => 501,  601 => 499,  593 => 497,  591 => 496,  583 => 490,  579 => 489,  576 => 488,  568 => 482,  566 => 481,  486 => 403,  479 => 402,  76 => 6,  69 => 5,  55 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Dashboard Admin - HayawenTN{% endblock %}

{% block stylesheets %}
{{ parent() }}
<style>
    .page-header {
        background: linear-gradient(135deg, #1F734F 0%, #1B815C 100%);
        padding: 40px 20px;
        margin-bottom: 40px;
        text-align: center;
        color: white;
    }

    .page-header h1 {
        font-size: 36px;
        margin: 0;
        font-weight: bold;
    }

    .container-page {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        gap: 30px;
    }

    /* SIDEBAR */
    .sidebar {
        width: 250px;
        flex-shrink: 0;
    }

    .sidebar-section {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .sidebar-section h3 {
        font-size: 18px;
        margin-bottom: 15px;
        color: #1F734F;
        font-weight: bold;
        text-transform: uppercase;
    }

    .filter-group {
        margin-bottom: 15px;
    }

    .filter-group label {
        display: flex;
        align-items: center;
        padding: 8px 0;
        cursor: pointer;
        color: #484848;
        transition: color 0.3s;
    }

    .filter-group label:hover {
        color: #1F734F;
    }

    .filter-group input[type=\"checkbox\"] {
        margin-right: 10px;
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .filter-count {
        margin-left: auto;
        color: #999;
        font-size: 14px;
    }

    .price-inputs {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .price-inputs input {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    /* MAIN CONTENT */
    .main-content-page {
        flex: 1;
    }

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 15px 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .toolbar-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .toolbar-left label {
        font-weight: 600;
        color: #484848;
    }

    .toolbar-left select {
        padding: 8px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
    }

    .view-toggle {
        display: flex;
        gap: 10px;
    }

    .view-btn {
        width: 40px;
        height: 40px;
        border: 2px solid #ddd;
        background: white;
        border-radius: 5px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .view-btn.active {
        background: #EF7C12;
        border-color: #EF7C12;
        color: white;
    }

    .view-btn:hover {
        border-color: #EF7C12;
    }

    /* PRODUCTS GRID */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .product-badges {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        color: white;
        text-transform: uppercase;
    }

    .badge-new {
        background-color: #EF7C12;
    }

    .badge-promo {
        background-color: #E74C3C;
    }

    .product-image {
        width: 100%;
        height: 250px;
        overflow: hidden;
        background: #f5f5f5;
        position: relative;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-info {
        padding: 20px;
    }

    .product-category {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .product-name {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
        min-height: 44px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 12px;
    }

    .stars {
        color: #FFD700;
        font-size: 14px;
    }

    .product-price {
        font-size: 24px;
        font-weight: bold;
        color: #EF7C12;
        margin-bottom: 15px;
    }

    .product-price .currency {
        font-size: 16px;
    }

    .old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 16px;
        margin-left: 10px;
    }

    .product-actions {
        display: flex;
        gap: 10px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .action-btn {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.3s;
        background: white;
        color: #484848;
        border: 2px solid #ddd;
    }

    .action-btn:hover {
        transform: scale(1.05);
    }

    .btn-cart {
        flex: 3;
        background: #EF7C12;
        color: white;
        border-color: #EF7C12;
        font-weight: 600;
    }

    .btn-cart:hover {
        background: #d66d0f;
    }

    .btn-wishlist:hover,
    .btn-compare:hover,
    .btn-view:hover {
        color: #EF7C12;
        border-color: #EF7C12;
    }

    .stock-status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .in-stock {
        background: #D4EDDA;
        color: #155724;
    }

    .low-stock {
        background: #FFF3CD;
        color: #856404;
    }

    .out-stock {
        background: #F8D7DA;
        color: #721C24;
    }

    .no-products {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .no-products i {
        font-size: 80px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .no-products h3 {
        font-size: 24px;
        color: #484848;
        margin-bottom: 10px;
    }

    .no-products p {
        color: #999;
    }

    @media (max-width: 1024px) {
        .container-page {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
        }

        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .toolbar {
            flex-direction: column;
            gap: 15px;
        }
    }

    @media (max-width: 480px) {
        .products-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
{% endblock %}

{% block body %}
<div class=\"page-header\">
    <h1>🐾 Nos Animaux Disponibles</h1>
</div>

<div class=\"container-page\">
    <!-- SIDEBAR -->
    <aside class=\"sidebar\">
        <div class=\"sidebar-section\">
            <h3>Catégories</h3>
            <div class=\"filter-group\">
                <label>
                    <input type=\"checkbox\" name=\"type\" value=\"chien\">
                    Chien
                    <span class=\"filter-count\">(12)</span>
                </label>
                <label>
                    <input type=\"checkbox\" name=\"type\" value=\"chat\">
                    Chat
                    <span class=\"filter-count\">(8)</span>
                </label>
                <label>
                    <input type=\"checkbox\" name=\"type\" value=\"lapin\">
                    Lapin
                    <span class=\"filter-count\">(5)</span>
                </label>
                <label>
                    <input type=\"checkbox\" name=\"type\" value=\"hamster\">
                    Hamster
                    <span class=\"filter-count\">(3)</span>
                </label>
            </div>
        </div>

        <div class=\"sidebar-section\">
            <h3>Prix</h3>
            <div class=\"price-inputs\">
                <input type=\"number\" placeholder=\"Min\" min=\"0\">
                <input type=\"number\" placeholder=\"Max\" min=\"0\">
            </div>
        </div>

        <div class=\"sidebar-section\">
            <h3>Top Ventes</h3>
            <div class=\"filter-group\">
                <label>
                    <input type=\"checkbox\" name=\"bestseller\">
                    Meilleures ventes
                </label>
                <label>
                    <input type=\"checkbox\" name=\"new\">
                    Nouveautés
                </label>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class=\"main-content-page\">
        <div class=\"toolbar\">
            <div class=\"toolbar-left\">
                <label>TRIER PAR:</label>
                <select>
                    <option value=\"popularite\">Popularité</option>
                    <option value=\"prix-asc\">Prix croissant</option>
                    <option value=\"prix-desc\">Prix décroissant</option>
                    <option value=\"nom\">Nom (A-Z)</option>
                </select>
            </div>
            <div class=\"view-toggle\">
                <button class=\"view-btn active\" title=\"Grille\">
                    <i class=\"fas fa-th\"></i>
                </button>
                <button class=\"view-btn\" title=\"Liste\">
                    <i class=\"fas fa-list\"></i>
                </button>
            </div>
        </div>

        {% if animaux is empty %}
            <div class=\"no-products\">
                <i class=\"fas fa-paw\"></i>
                <h3>Aucun animal disponible</h3>
                <p>Revenez bientôt pour découvrir nos adorables compagnons !</p>
            </div>
        {% else %}
            <div class=\"products-grid\">
                {% for animal in animaux %}
                <div class=\"product-card\">
                    <div class=\"product-badges\">
                        <span class=\"badge badge-new\">NEW</span>
                    </div>
                    
                    <div class=\"product-image\">
                        {% if animal.image %}
                            <img src=\"{{ asset('image/Animaux/' ~ animal.image) }}\" alt=\"{{ animal.nom }}\">
                        {% else %}
                            <img src=\"{{ asset('image/Animaux/chien1.png') }}\" alt=\"{{ animal.nom }}\">
                        {% endif %}
                    </div>

                    <div class=\"product-info\">
                        <div class=\"product-category\">{{ animal.type }}</div>
                        <h3 class=\"product-name\">{{ animal.nom }}</h3>
                        
                        <div class=\"product-rating\">
                            <span class=\"stars\">★★★★★</span>
                        </div>

                        {% if animal.stock > 0 %}
                            {% if animal.stock <= 5 %}
                                <span class=\"stock-status low-stock\">Stock limité ({{ animal.stock }})</span>
                            {% else %}
                                <span class=\"stock-status in-stock\">En stock</span>
                            {% endif %}
                        {% else %}
                            <span class=\"stock-status out-stock\">Rupture de stock</span>
                        {% endif %}

                        <div class=\"product-price\">
                            {{ animal.prix|number_format(3, '.', ' ') }} <span class=\"currency\">DT</span>
                        </div>

                        <div class=\"product-actions\">
                            <button class=\"action-btn btn-wishlist\" title=\"Favoris\">
                                <i class=\"fas fa-heart\"></i>
                            </button>
                            <button class=\"action-btn btn-cart\">
                                <i class=\"fas fa-shopping-cart\"></i> Ajouter
                            </button>
                            <button class=\"action-btn btn-view\" title=\"Voir\">
                                <i class=\"fas fa-eye\"></i>
                            </button>
                        </div>
                    </div>
                </div>
                {% endfor %}
            </div>
        {% endif %}
    </div>
</div>
{% endblock %}", "animal/index.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\animal\\index.html.twig");
    }
}
