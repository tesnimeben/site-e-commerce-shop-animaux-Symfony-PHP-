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

/* annonce/mes_annonces.html.twig */
class __TwigTemplate_69c6412302b678f457ad1e0ccdf89d750be477d9e689396d4fb230496139833a extends Template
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
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "annonce/mes_annonces.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "annonce/mes_annonces.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Mes Annonces - HayawenTN";
        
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
    .annonces-container {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .page-header h1 {
        font-size: 32px;
        color: #1F734F;
    }

    .btn-add {
        padding: 12px 24px;
        background: #1F734F;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add:hover {
        background: #1a5f42;
    }

    .annonces-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
    }

    .annonce-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }

    .annonce-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .annonce-image {
        width: 100%;
        height: 200px;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 64px;
        position: relative;
    }

    .annonce-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .annonce-status {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-en_attente {
        background: #fff3cd;
        color: #856404;
    }

    .status-accepte {
        background: #d4edda;
        color: #155724;
    }

    .status-refuse {
        background: #f8d7da;
        color: #721c24;
    }

    .annonce-content {
        padding: 20px;
    }

    .annonce-type {
        display: inline-block;
        padding: 4px 10px;
        background: #e3f2fd;
        color: #1976d2;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .annonce-title {
        font-size: 20px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .annonce-price {
        font-size: 24px;
        font-weight: bold;
        color: #1F734F;
        margin-bottom: 10px;
    }

    .annonce-date {
        font-size: 13px;
        color: #999;
        margin-bottom: 15px;
    }

    .annonce-actions {
        display: flex;
        gap: 10px;
        padding-top: 15px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-delete {
        flex: 1;
        padding: 10px;
        background: #ffebee;
        color: #c62828;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-delete:hover {
        background: #c62828;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .empty-state i {
        font-size: 80px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 24px;
        color: #666;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #999;
        margin-bottom: 30px;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }
</style>
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 205
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 206
        yield "<div class=\"annonces-container\">
    ";
        // line 207
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 207, $this->source); })()), "flashes", ["success"], "method", false, false, false, 207));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 208
            yield "        <div class=\"alert alert-success\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['message'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 210
        yield "
    <div class=\"page-header\">
        <h1>📢 Mes Annonces</h1>
        <a href=\"";
        // line 213
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_annonce_ajouter");
        yield "\" class=\"btn-add\">
            <i class=\"fas fa-plus\"></i> Nouvelle annonce
        </a>
    </div>

    ";
        // line 218
        if ((1 === CoreExtension::compare(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["annonces"]) || array_key_exists("annonces", $context) ? $context["annonces"] : (function () { throw new RuntimeError('Variable "annonces" does not exist.', 218, $this->source); })())), 0))) {
            // line 219
            yield "        <div class=\"annonces-grid\">
            ";
            // line 220
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["annonces"]) || array_key_exists("annonces", $context) ? $context["annonces"] : (function () { throw new RuntimeError('Variable "annonces" does not exist.', 220, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["annonce"]) {
                // line 221
                yield "                <div class=\"annonce-card\">
                    <div class=\"annonce-image\">
                        ";
                // line 223
                if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "type", [], "any", false, false, false, 223), "animal"))) {
                    // line 224
                    yield "                            🐾
                        ";
                } elseif ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source,                 // line 225
$context["annonce"], "type", [], "any", false, false, false, 225), "nourriture"))) {
                    // line 226
                    yield "                            🍖
                        ";
                } else {
                    // line 228
                    yield "                            🎾
                        ";
                }
                // line 230
                yield "
                        <span class=\"annonce-status status-";
                // line 231
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "statut", [], "any", false, false, false, 231), "html", null, true);
                yield "\">
                            ";
                // line 232
                if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "statut", [], "any", false, false, false, 232), "en_attente"))) {
                    // line 233
                    yield "                                ⏳ En attente
                            ";
                } elseif ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source,                 // line 234
$context["annonce"], "statut", [], "any", false, false, false, 234), "accepte"))) {
                    // line 235
                    yield "                                ✓ Acceptée
                            ";
                } else {
                    // line 237
                    yield "                                ✗ Refusée
                            ";
                }
                // line 239
                yield "                        </span>
                    </div>

                    <div class=\"annonce-content\">
                        <span class=\"annonce-type\">";
                // line 243
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "type", [], "any", false, false, false, 243), "html", null, true);
                yield "</span>
                        <h3 class=\"annonce-title\">";
                // line 244
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "titre", [], "any", false, false, false, 244), "html", null, true);
                yield "</h3>
                        <div class=\"annonce-price\">";
                // line 245
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "prix", [], "any", false, false, false, 245), 3, ".", " "), "html", null, true);
                yield " DT</div>
                        <div class=\"annonce-date\">
                            📅 ";
                // line 247
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "dateCreation", [], "any", false, false, false, 247), "d/m/Y à H:i"), "html", null, true);
                yield "
                        </div>

                        ";
                // line 250
                if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "statut", [], "any", false, false, false, 250), "accepte"))) {
                    // line 251
                    yield "                            <div style=\"padding: 10px; background: #d4edda; border-radius: 8px; font-size: 14px; color: #155724; margin-bottom: 15px;\">
                                ✓ Votre annonce est maintenant visible sur le site !
                            </div>
                        ";
                } elseif ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source,                 // line 254
$context["annonce"], "statut", [], "any", false, false, false, 254), "refuse"))) {
                    // line 255
                    yield "                            <div style=\"padding: 10px; background: #f8d7da; border-radius: 8px; font-size: 14px; color: #721c24; margin-bottom: 15px;\">
                                ✗ Votre annonce a été refusée par l'administrateur
                            </div>
                        ";
                }
                // line 259
                yield "
                        <div class=\"annonce-actions\">
                            <form method=\"POST\" action=\"";
                // line 261
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_annonce_supprimer", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "id", [], "any", false, false, false, 261)]), "html", null, true);
                yield "\" onsubmit=\"return confirm('Supprimer cette annonce ?');\">
                                <button type=\"submit\" class=\"btn-delete\">
                                    <i class=\"fas fa-trash\"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['annonce'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 270
            yield "        </div>
    ";
        } else {
            // line 272
            yield "        <div class=\"empty-state\">
            <i class=\"fas fa-bullhorn\"></i>
            <h3>Aucune annonce</h3>
            <p>Vous n'avez pas encore publié d'annonce</p>
            <a href=\"";
            // line 276
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_annonce_ajouter");
            yield "\" class=\"btn-add\">
                <i class=\"fas fa-plus\"></i> Créer ma première annonce
            </a>
        </div>
    ";
        }
        // line 281
        yield "</div>
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "annonce/mes_annonces.html.twig";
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
        return array (  445 => 281,  437 => 276,  431 => 272,  427 => 270,  412 => 261,  408 => 259,  402 => 255,  400 => 254,  395 => 251,  393 => 250,  387 => 247,  382 => 245,  378 => 244,  374 => 243,  368 => 239,  364 => 237,  360 => 235,  358 => 234,  355 => 233,  353 => 232,  349 => 231,  346 => 230,  342 => 228,  338 => 226,  336 => 225,  333 => 224,  331 => 223,  327 => 221,  323 => 220,  320 => 219,  318 => 218,  310 => 213,  305 => 210,  296 => 208,  292 => 207,  289 => 206,  282 => 205,  76 => 6,  69 => 5,  55 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mes Annonces - HayawenTN{% endblock %}

{% block stylesheets %}
{{ parent() }}
<style>
    .annonces-container {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .page-header h1 {
        font-size: 32px;
        color: #1F734F;
    }

    .btn-add {
        padding: 12px 24px;
        background: #1F734F;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add:hover {
        background: #1a5f42;
    }

    .annonces-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
    }

    .annonce-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }

    .annonce-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .annonce-image {
        width: 100%;
        height: 200px;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 64px;
        position: relative;
    }

    .annonce-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .annonce-status {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-en_attente {
        background: #fff3cd;
        color: #856404;
    }

    .status-accepte {
        background: #d4edda;
        color: #155724;
    }

    .status-refuse {
        background: #f8d7da;
        color: #721c24;
    }

    .annonce-content {
        padding: 20px;
    }

    .annonce-type {
        display: inline-block;
        padding: 4px 10px;
        background: #e3f2fd;
        color: #1976d2;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .annonce-title {
        font-size: 20px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .annonce-price {
        font-size: 24px;
        font-weight: bold;
        color: #1F734F;
        margin-bottom: 10px;
    }

    .annonce-date {
        font-size: 13px;
        color: #999;
        margin-bottom: 15px;
    }

    .annonce-actions {
        display: flex;
        gap: 10px;
        padding-top: 15px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-delete {
        flex: 1;
        padding: 10px;
        background: #ffebee;
        color: #c62828;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-delete:hover {
        background: #c62828;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .empty-state i {
        font-size: 80px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 24px;
        color: #666;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #999;
        margin-bottom: 30px;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }
</style>
{% endblock %}

{% block body %}
<div class=\"annonces-container\">
    {% for message in app.flashes('success') %}
        <div class=\"alert alert-success\">{{ message }}</div>
    {% endfor %}

    <div class=\"page-header\">
        <h1>📢 Mes Annonces</h1>
        <a href=\"{{ path('app_annonce_ajouter') }}\" class=\"btn-add\">
            <i class=\"fas fa-plus\"></i> Nouvelle annonce
        </a>
    </div>

    {% if annonces|length > 0 %}
        <div class=\"annonces-grid\">
            {% for annonce in annonces %}
                <div class=\"annonce-card\">
                    <div class=\"annonce-image\">
                        {% if annonce.type == 'animal' %}
                            🐾
                        {% elseif annonce.type == 'nourriture' %}
                            🍖
                        {% else %}
                            🎾
                        {% endif %}

                        <span class=\"annonce-status status-{{ annonce.statut }}\">
                            {% if annonce.statut == 'en_attente' %}
                                ⏳ En attente
                            {% elseif annonce.statut == 'accepte' %}
                                ✓ Acceptée
                            {% else %}
                                ✗ Refusée
                            {% endif %}
                        </span>
                    </div>

                    <div class=\"annonce-content\">
                        <span class=\"annonce-type\">{{ annonce.type }}</span>
                        <h3 class=\"annonce-title\">{{ annonce.titre }}</h3>
                        <div class=\"annonce-price\">{{ annonce.prix|number_format(3, '.', ' ') }} DT</div>
                        <div class=\"annonce-date\">
                            📅 {{ annonce.dateCreation|date('d/m/Y à H:i') }}
                        </div>

                        {% if annonce.statut == 'accepte' %}
                            <div style=\"padding: 10px; background: #d4edda; border-radius: 8px; font-size: 14px; color: #155724; margin-bottom: 15px;\">
                                ✓ Votre annonce est maintenant visible sur le site !
                            </div>
                        {% elseif annonce.statut == 'refuse' %}
                            <div style=\"padding: 10px; background: #f8d7da; border-radius: 8px; font-size: 14px; color: #721c24; margin-bottom: 15px;\">
                                ✗ Votre annonce a été refusée par l'administrateur
                            </div>
                        {% endif %}

                        <div class=\"annonce-actions\">
                            <form method=\"POST\" action=\"{{ path('app_annonce_supprimer', {id: annonce.id}) }}\" onsubmit=\"return confirm('Supprimer cette annonce ?');\">
                                <button type=\"submit\" class=\"btn-delete\">
                                    <i class=\"fas fa-trash\"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            {% endfor %}
        </div>
    {% else %}
        <div class=\"empty-state\">
            <i class=\"fas fa-bullhorn\"></i>
            <h3>Aucune annonce</h3>
            <p>Vous n'avez pas encore publié d'annonce</p>
            <a href=\"{{ path('app_annonce_ajouter') }}\" class=\"btn-add\">
                <i class=\"fas fa-plus\"></i> Créer ma première annonce
            </a>
        </div>
    {% endif %}
</div>
{% endblock %}", "annonce/mes_annonces.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\annonce\\mes_annonces.html.twig");
    }
}
