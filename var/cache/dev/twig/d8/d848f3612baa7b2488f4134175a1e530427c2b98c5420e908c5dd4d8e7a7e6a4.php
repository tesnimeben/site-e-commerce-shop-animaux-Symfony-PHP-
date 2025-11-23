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

/* admin/base_admin.html.twig */
class __TwigTemplate_c2fad129afec5c8a49f612921f3b3341a07e07022231dc4a3c8fa15f098aa9b5 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'extra_styles' => [$this, 'block_extra_styles'],
            'admin_content' => [$this, 'block_admin_content'],
            'extra_scripts' => [$this, 'block_extra_scripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/base_admin.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css\">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        /* NAVBAR HAUT */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .top-navbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        .search-bar {
            position: relative;
        }

        .search-bar input {
            width: 400px;
            padding: 10px 40px 10px 15px;
            border: none;
            border-radius: 25px;
            background: rgba(255,255,255,0.2);
            color: white;
            font-size: 14px;
        }

        .search-bar input::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .search-bar button {
            position: absolute;
            right: 5px;
            top: 5px;
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            color: white;
            cursor: pointer;
        }

        .top-navbar-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .notification-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff4757;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 25px;
            color: white;
        }

        .admin-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: white;
            color: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 70px;
            bottom: 0;
            width: 260px;
            background: #2c3e50;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 900;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-section {
            margin-bottom: 25px;
        }

        .menu-section-title {
            padding: 0 20px 10px;
            color: #95a5a6;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255,255,255,0.1);
            border-left-color: #667eea;
        }

        .menu-item i {
            font-size: 18px;
            width: 24px;
        }

        /* CONTENU */
        .main-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 30px;
            min-height: calc(100vh - 70px);
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .sidebar {
                width: 70px;
            }

            .main-content {
                margin-left: 70px;
            }

            .menu-item span,
            .menu-section-title {
                display: none;
            }

            .search-bar input {
                width: 250px;
            }
        }
    </style>

    ";
        // line 223
        yield from $this->unwrap()->yieldBlock('extra_styles', $context, $blocks);
        // line 224
        yield "</head>
<body>
    <!-- NAVBAR HAUT -->
    <nav class=\"top-navbar\">
        <div class=\"top-navbar-left\">
            <a href=\"";
        // line 229
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
        yield "\" class=\"logo\">
                <span>🐾</span>
                <span>HayawenTN</span>
            </a>

            <div class=\"search-bar\">
                <input type=\"text\" placeholder=\"Rechercher...\">
                <button><i class=\"fas fa-search\"></i></button>
            </div>
        </div>

        <div class=\"top-navbar-right\">
            <div class=\"notification-btn\">
                <i class=\"fas fa-bell\"></i>
                <span class=\"notification-badge\">3</span>
            </div>

            <div class=\"admin-profile\">
                <div class=\"admin-avatar\">
                    ";
        // line 248
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 248, $this->source); })()), "user", [], "any", false, false, false, 248), "prenom", [], "any", false, false, false, 248)), "html", null, true);
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 248, $this->source); })()), "user", [], "any", false, false, false, 248), "nom", [], "any", false, false, false, 248)), "html", null, true);
        yield "
                </div>
                <div>
                    <div style=\"font-size: 14px; font-weight: 600;\">
                        Bonjour, ";
        // line 252
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 252, $this->source); })()), "user", [], "any", false, false, false, 252), "prenom", [], "any", false, false, false, 252), "html", null, true);
        yield " !
                    </div>
                    <div style=\"font-size: 11px; opacity: 0.8;\">
                        Administrateur
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class=\"sidebar\">
        <div class=\"sidebar-menu\">
            <div class=\"menu-section\">
                <div class=\"menu-section-title\">Principal</div>
                <a href=\"";
        // line 267
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
        yield "\" class=\"menu-item ";
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 267, $this->source); })()), "request", [], "any", false, false, false, 267), "get", ["_route"], "method", false, false, false, 267), "app_admin_dashboard"))) {
            yield "active";
        }
        yield "\">
                    <i class=\"fas fa-home\"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class=\"menu-section\">
                <div class=\"menu-section-title\">Gestion Produits</div>
                <a href=\"";
        // line 275
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_animaux");
        yield "\" class=\"menu-item ";
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 275, $this->source); })()), "request", [], "any", false, false, false, 275), "get", ["_route"], "method", false, false, false, 275), "app_admin_animaux"))) {
            yield "active";
        }
        yield "\">
                    <i class=\"fas fa-paw\"></i>
                    <span>Gestion Animaux</span>
                </a>
                <a href=\"";
        // line 279
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_nourriture");
        yield "\" class=\"menu-item ";
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 279, $this->source); })()), "request", [], "any", false, false, false, 279), "get", ["_route"], "method", false, false, false, 279), "app_admin_nourriture"))) {
            yield "active";
        }
        yield "\">
                    <i class=\"fas fa-drumstick-bite\"></i>
                    <span>Gestion Nourriture</span>
                </a>
                <a href=\"";
        // line 283
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_accessoires");
        yield "\" class=\"menu-item ";
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 283, $this->source); })()), "request", [], "any", false, false, false, 283), "get", ["_route"], "method", false, false, false, 283), "app_admin_accessoires"))) {
            yield "active";
        }
        yield "\">
                    <i class=\"fas fa-bag-shopping\"></i>
                    <span>Gestion Accessoires</span>
                </a>
            </div>
<div class=\"menu-section\">
    <div class=\"menu-section-title\">Annonces</div>
    <a href=\"";
        // line 290
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_annonces");
        yield "\" class=\"menu-item ";
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 290, $this->source); })()), "request", [], "any", false, false, false, 290), "get", ["_route"], "method", false, false, false, 290), "app_admin_annonces"))) {
            yield "active";
        }
        yield "\">
        <i class=\"fas fa-bullhorn\"></i>
        <span>Gestion Annonces</span>
    </a>
</div>
            <div class=\"menu-section\">
                <div class=\"menu-section-title\">Utilisateurs</div>
                <a href=\"";
        // line 297
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_users");
        yield "\" class=\"menu-item ";
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 297, $this->source); })()), "request", [], "any", false, false, false, 297), "get", ["_route"], "method", false, false, false, 297), "app_admin_users"))) {
            yield "active";
        }
        yield "\">
                    <i class=\"fas fa-users\"></i>
                    <span>Gestion Users</span>
                </a>
            </div>

            <div class=\"menu-section\">
                <div class=\"menu-section-title\">Compte</div>
                <a href=\"";
        // line 305
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_profile");
        yield "\" class=\"menu-item ";
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 305, $this->source); })()), "request", [], "any", false, false, false, 305), "get", ["_route"], "method", false, false, false, 305), "app_admin_profile"))) {
            yield "active";
        }
        yield "\">
                    <i class=\"fas fa-user-cog\"></i>
                    <span>Mon Profil</span>
                </a>
                <a href=\"";
        // line 309
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"menu-item\">
                    <i class=\"fas fa-globe\"></i>
                    <span>Voir le site</span>
                </a>
                <a href=\"";
        // line 313
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\" class=\"menu-item\">
                    <i class=\"fas fa-sign-out-alt\"></i>
                    <span>Déconnexion</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- CONTENU -->
    <main class=\"main-content\">
        ";
        // line 323
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 323, $this->source); })()), "flashes", ["success"], "method", false, false, false, 323));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 324
            yield "            <div class=\"alert alert-success\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['message'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 326
        yield "
        ";
        // line 327
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 327, $this->source); })()), "flashes", ["error"], "method", false, false, false, 327));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 328
            yield "            <div class=\"alert alert-error\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['message'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 330
        yield "
        ";
        // line 331
        yield from $this->unwrap()->yieldBlock('admin_content', $context, $blocks);
        // line 332
        yield "    </main>

    ";
        // line 334
        yield from $this->unwrap()->yieldBlock('extra_scripts', $context, $blocks);
        // line 335
        yield "</body>
</html>";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 6
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Admin - HayawenTN";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 223
    public function block_extra_styles($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_styles"));

        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 331
    public function block_admin_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "admin_content"));

        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 334
    public function block_extra_scripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_scripts"));

        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/base_admin.html.twig";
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
        return array (  529 => 334,  516 => 331,  503 => 223,  489 => 6,  480 => 335,  478 => 334,  474 => 332,  472 => 331,  469 => 330,  460 => 328,  456 => 327,  453 => 326,  444 => 324,  440 => 323,  427 => 313,  420 => 309,  409 => 305,  394 => 297,  380 => 290,  366 => 283,  355 => 279,  344 => 275,  329 => 267,  311 => 252,  303 => 248,  281 => 229,  274 => 224,  272 => 223,  52 => 6,  45 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{% block title %}Admin - HayawenTN{% endblock %}</title>
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css\">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        /* NAVBAR HAUT */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .top-navbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        .search-bar {
            position: relative;
        }

        .search-bar input {
            width: 400px;
            padding: 10px 40px 10px 15px;
            border: none;
            border-radius: 25px;
            background: rgba(255,255,255,0.2);
            color: white;
            font-size: 14px;
        }

        .search-bar input::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .search-bar button {
            position: absolute;
            right: 5px;
            top: 5px;
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            color: white;
            cursor: pointer;
        }

        .top-navbar-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .notification-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff4757;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 25px;
            color: white;
        }

        .admin-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: white;
            color: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 70px;
            bottom: 0;
            width: 260px;
            background: #2c3e50;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 900;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-section {
            margin-bottom: 25px;
        }

        .menu-section-title {
            padding: 0 20px 10px;
            color: #95a5a6;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255,255,255,0.1);
            border-left-color: #667eea;
        }

        .menu-item i {
            font-size: 18px;
            width: 24px;
        }

        /* CONTENU */
        .main-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 30px;
            min-height: calc(100vh - 70px);
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .sidebar {
                width: 70px;
            }

            .main-content {
                margin-left: 70px;
            }

            .menu-item span,
            .menu-section-title {
                display: none;
            }

            .search-bar input {
                width: 250px;
            }
        }
    </style>

    {% block extra_styles %}{% endblock %}
</head>
<body>
    <!-- NAVBAR HAUT -->
    <nav class=\"top-navbar\">
        <div class=\"top-navbar-left\">
            <a href=\"{{ path('app_admin_dashboard') }}\" class=\"logo\">
                <span>🐾</span>
                <span>HayawenTN</span>
            </a>

            <div class=\"search-bar\">
                <input type=\"text\" placeholder=\"Rechercher...\">
                <button><i class=\"fas fa-search\"></i></button>
            </div>
        </div>

        <div class=\"top-navbar-right\">
            <div class=\"notification-btn\">
                <i class=\"fas fa-bell\"></i>
                <span class=\"notification-badge\">3</span>
            </div>

            <div class=\"admin-profile\">
                <div class=\"admin-avatar\">
                    {{ app.user.prenom|first }}{{ app.user.nom|first }}
                </div>
                <div>
                    <div style=\"font-size: 14px; font-weight: 600;\">
                        Bonjour, {{ app.user.prenom }} !
                    </div>
                    <div style=\"font-size: 11px; opacity: 0.8;\">
                        Administrateur
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class=\"sidebar\">
        <div class=\"sidebar-menu\">
            <div class=\"menu-section\">
                <div class=\"menu-section-title\">Principal</div>
                <a href=\"{{ path('app_admin_dashboard') }}\" class=\"menu-item {% if app.request.get('_route') == 'app_admin_dashboard' %}active{% endif %}\">
                    <i class=\"fas fa-home\"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class=\"menu-section\">
                <div class=\"menu-section-title\">Gestion Produits</div>
                <a href=\"{{ path('app_admin_animaux') }}\" class=\"menu-item {% if app.request.get('_route') == 'app_admin_animaux' %}active{% endif %}\">
                    <i class=\"fas fa-paw\"></i>
                    <span>Gestion Animaux</span>
                </a>
                <a href=\"{{ path('app_admin_nourriture') }}\" class=\"menu-item {% if app.request.get('_route') == 'app_admin_nourriture' %}active{% endif %}\">
                    <i class=\"fas fa-drumstick-bite\"></i>
                    <span>Gestion Nourriture</span>
                </a>
                <a href=\"{{ path('app_admin_accessoires') }}\" class=\"menu-item {% if app.request.get('_route') == 'app_admin_accessoires' %}active{% endif %}\">
                    <i class=\"fas fa-bag-shopping\"></i>
                    <span>Gestion Accessoires</span>
                </a>
            </div>
<div class=\"menu-section\">
    <div class=\"menu-section-title\">Annonces</div>
    <a href=\"{{ path('app_admin_annonces') }}\" class=\"menu-item {% if app.request.get('_route') == 'app_admin_annonces' %}active{% endif %}\">
        <i class=\"fas fa-bullhorn\"></i>
        <span>Gestion Annonces</span>
    </a>
</div>
            <div class=\"menu-section\">
                <div class=\"menu-section-title\">Utilisateurs</div>
                <a href=\"{{ path('app_admin_users') }}\" class=\"menu-item {% if app.request.get('_route') == 'app_admin_users' %}active{% endif %}\">
                    <i class=\"fas fa-users\"></i>
                    <span>Gestion Users</span>
                </a>
            </div>

            <div class=\"menu-section\">
                <div class=\"menu-section-title\">Compte</div>
                <a href=\"{{ path('app_admin_profile') }}\" class=\"menu-item {% if app.request.get('_route') == 'app_admin_profile' %}active{% endif %}\">
                    <i class=\"fas fa-user-cog\"></i>
                    <span>Mon Profil</span>
                </a>
                <a href=\"{{ path('app_home') }}\" class=\"menu-item\">
                    <i class=\"fas fa-globe\"></i>
                    <span>Voir le site</span>
                </a>
                <a href=\"{{ path('app_logout') }}\" class=\"menu-item\">
                    <i class=\"fas fa-sign-out-alt\"></i>
                    <span>Déconnexion</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- CONTENU -->
    <main class=\"main-content\">
        {% for message in app.flashes('success') %}
            <div class=\"alert alert-success\">{{ message }}</div>
        {% endfor %}

        {% for message in app.flashes('error') %}
            <div class=\"alert alert-error\">{{ message }}</div>
        {% endfor %}

        {% block admin_content %}{% endblock %}
    </main>

    {% block extra_scripts %}{% endblock %}
</body>
</html>", "admin/base_admin.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\admin\\base_admin.html.twig");
    }
}
