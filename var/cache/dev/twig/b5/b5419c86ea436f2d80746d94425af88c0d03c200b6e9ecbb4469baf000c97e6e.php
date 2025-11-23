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

/* base.html.twig */
class __TwigTemplate_c5331c4f4c71eb9b3c7b0c53ce8aefefe37c8901f34b0754933ecfb164b71c50 extends Template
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
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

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
    
    ";
        // line 9
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 12
        yield "</head>
<body>
    <!-- NAVBAR -->
    <header>
        <div class=\"top-header\">
            <div class=\"header-container\">
                <div class=\"logo\">
                    <a href=\"";
        // line 19
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\">
                        <img src=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/loogo1.png"), "html", null, true);
        yield "\" alt=\"HayawenTN Logo\">
                    </a>
                </div>

                <div class=\"search-bar\">
                    <input type=\"text\" placeholder=\"Recherche par nom ou catégorie...\">
                    <button class=\"search-btn\">
                        <i class=\"fas fa-search\"></i>
                    </button>
                </div>

                <div class=\"user-icons\">
                      ";
        // line 32
        if ($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("IS_AUTHENTICATED_FULLY")) {
            // line 33
            yield "            <div class=\"user-menu\">
                <button class=\"user-button\">
                    👤 ";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 35, $this->source); })()), "user", [], "any", false, false, false, 35), "prenom", [], "any", false, false, false, 35), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 35, $this->source); })()), "user", [], "any", false, false, false, 35), "nom", [], "any", false, false, false, 35), "html", null, true);
            yield "
                </button>
                <div class=\"user-dropdown\">
                    <p>Bonjour, ";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 38, $this->source); })()), "user", [], "any", false, false, false, 38), "prenom", [], "any", false, false, false, 38), "html", null, true);
            yield " !</p>
                    ";
            // line 39
            if ($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) {
                // line 40
                yield "                        <a href=\"";
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
                yield "\">📊 Dashboard Admin</a>
                    ";
            }
            // line 42
            yield "                    <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_mes_annonces");
            yield "\">📢 Mes Annonces</a>
                    <a href=\"";
            // line 43
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_annonce_ajouter");
            yield "\">➕ Nouvelle Annonce</a>
                    <a href=\"";
            // line 44
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\">🚪 Déconnexion</a>
                </div>
            </div>
        ";
        } else {
            // line 48
            yield "            <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\" login-btn\"> <i class=\"fas fa-user\"></i></a>
        ";
        }
        // line 50
        yield "                    <a href=\"#\" title=\"Panier\">
                        <i class=\"fas fa-shopping-cart\"></i>
                        <span class=\"cart-badge\">0</span>
                    </a>
                    <a href=\"#\" title=\"Notifications\">
                        <i class=\"fas fa-bell\"></i>
                    </a>
                    <a href=\"#\" title=\"Favoris\">
                        <i class=\"fas fa-heart\"></i>
                    </a>
                </div>
            </div>
        </div>

<nav class=\"main-nav\">
    <div class=\"nav-container\">
        <a href=\"/\" class=\"";
        // line 66
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 66, $this->source); })()), "request", [], "any", false, false, false, 66), "get", ["_route"], "method", false, false, false, 66), "app_home"))) {
            yield "active";
        }
        yield "\">Accueil</a>
        <a href=\"/animaux\" class=\"";
        // line 67
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 67, $this->source); })()), "request", [], "any", false, false, false, 67), "get", ["_route"], "method", false, false, false, 67), "app_animaux"))) {
            yield "active";
        }
        yield "\">Animaux</a>
        <a href=\"/nourriture\" class=\"";
        // line 68
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 68, $this->source); })()), "request", [], "any", false, false, false, 68), "get", ["_route"], "method", false, false, false, 68), "app_nourriture"))) {
            yield "active";
        }
        yield "\">Nourriture</a>
        <a href=\"/accessoires\" class=\"";
        // line 69
        if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 69, $this->source); })()), "request", [], "any", false, false, false, 69), "get", ["_route"], "method", false, false, false, 69), "app_accessoires"))) {
            yield "active";
        }
        yield "\">Accessoires</a>
        <a href=\"#\">Vétérinaires</a>
    </div>
</nav>
    </header>

    <!-- CONTENT -->
    <main class=\"main-content\">
        ";
        // line 77
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 78
        yield "    </main>

    <!-- FOOTER -->
    <footer>
        <div class=\"footer-container\">
            <div class=\"footer-section\">
                <h3>À Propos</h3>
                <ul>
                    <li><a href=\"#\">Qui sommes-nous ?</a></li>
                    <li><a href=\"#\">Notre mission</a></li>
                    <li><a href=\"#\">Contactez-nous</a></li>
                </ul>
            </div>

            <div class=\"footer-section\">
                <h3>Catégories</h3>
                <ul>
                    <li><a href=\"#\">Animaux</a></li>
                    <li><a href=\"#\">Nourriture</a></li>
                    <li><a href=\"#\">Accessoires</a></li>
                    <li><a href=\"#\">Vétérinaires</a></li>
                </ul>
            </div>

            <div class=\"footer-section\">
                <h3>Service Client</h3>
                <ul>
                    <li><a href=\"#\">FAQ</a></li>
                    <li><a href=\"#\">Livraison</a></li>
                    <li><a href=\"#\">Retours</a></li>
                    <li><a href=\"#\">Garantie</a></li>
                </ul>
            </div>

            <div class=\"footer-section\">
                <h3>Suivez-nous</h3>
                <div class=\"social-icons\">
                    <a href=\"#\" title=\"Facebook\"><i class=\"fab fa-facebook\"></i></a>
                    <a href=\"#\" title=\"Instagram\"><i class=\"fab fa-instagram\"></i></a>
                    <a href=\"#\" title=\"Twitter\"><i class=\"fab fa-twitter\"></i></a>
                    <a href=\"#\" title=\"YouTube\"><i class=\"fab fa-youtube\"></i></a>
                </div>
            </div>
        </div>

        <div class=\"footer-bottom\">
            <p>&copy; 2025 HayawenTN. Tous droits réservés.</p>
        </div>
    </footer>

 
</body>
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

        yield "HayawenTN - Animalerie en Ligne";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 9
    public function block_stylesheets($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 10
        yield "     <link rel=\"stylesheet\" href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/style.css"), "html", null, true);
        yield "\">
    ";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 77
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "base.html.twig";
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
        return array (  278 => 77,  267 => 10,  260 => 9,  246 => 6,  186 => 78,  184 => 77,  171 => 69,  165 => 68,  159 => 67,  153 => 66,  135 => 50,  129 => 48,  122 => 44,  118 => 43,  113 => 42,  107 => 40,  105 => 39,  101 => 38,  93 => 35,  89 => 33,  87 => 32,  72 => 20,  68 => 19,  59 => 12,  57 => 9,  51 => 6,  44 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{% block title %}HayawenTN - Animalerie en Ligne{% endblock %}</title>
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css\">
    
    {% block stylesheets %}
     <link rel=\"stylesheet\" href=\"{{ asset('css/style.css') }}\">
    {% endblock %}
</head>
<body>
    <!-- NAVBAR -->
    <header>
        <div class=\"top-header\">
            <div class=\"header-container\">
                <div class=\"logo\">
                    <a href=\"{{ path('app_home') }}\">
                        <img src=\"{{ asset('image/loogo1.png') }}\" alt=\"HayawenTN Logo\">
                    </a>
                </div>

                <div class=\"search-bar\">
                    <input type=\"text\" placeholder=\"Recherche par nom ou catégorie...\">
                    <button class=\"search-btn\">
                        <i class=\"fas fa-search\"></i>
                    </button>
                </div>

                <div class=\"user-icons\">
                      {% if is_granted('IS_AUTHENTICATED_FULLY') %}
            <div class=\"user-menu\">
                <button class=\"user-button\">
                    👤 {{ app.user.prenom }} {{ app.user.nom }}
                </button>
                <div class=\"user-dropdown\">
                    <p>Bonjour, {{ app.user.prenom }} !</p>
                    {% if is_granted('ROLE_ADMIN') %}
                        <a href=\"{{ path('app_admin_dashboard') }}\">📊 Dashboard Admin</a>
                    {% endif %}
                    <a href=\"{{ path('app_mes_annonces') }}\">📢 Mes Annonces</a>
                    <a href=\"{{ path('app_annonce_ajouter') }}\">➕ Nouvelle Annonce</a>
                    <a href=\"{{ path('app_logout') }}\">🚪 Déconnexion</a>
                </div>
            </div>
        {% else %}
            <a href=\"{{ path('app_login') }}\" class=\" login-btn\"> <i class=\"fas fa-user\"></i></a>
        {% endif %}
                    <a href=\"#\" title=\"Panier\">
                        <i class=\"fas fa-shopping-cart\"></i>
                        <span class=\"cart-badge\">0</span>
                    </a>
                    <a href=\"#\" title=\"Notifications\">
                        <i class=\"fas fa-bell\"></i>
                    </a>
                    <a href=\"#\" title=\"Favoris\">
                        <i class=\"fas fa-heart\"></i>
                    </a>
                </div>
            </div>
        </div>

<nav class=\"main-nav\">
    <div class=\"nav-container\">
        <a href=\"/\" class=\"{% if app.request.get('_route') == 'app_home' %}active{% endif %}\">Accueil</a>
        <a href=\"/animaux\" class=\"{% if app.request.get('_route') == 'app_animaux' %}active{% endif %}\">Animaux</a>
        <a href=\"/nourriture\" class=\"{% if app.request.get('_route') == 'app_nourriture' %}active{% endif %}\">Nourriture</a>
        <a href=\"/accessoires\" class=\"{% if app.request.get('_route') == 'app_accessoires' %}active{% endif %}\">Accessoires</a>
        <a href=\"#\">Vétérinaires</a>
    </div>
</nav>
    </header>

    <!-- CONTENT -->
    <main class=\"main-content\">
        {% block body %}{% endblock %}
    </main>

    <!-- FOOTER -->
    <footer>
        <div class=\"footer-container\">
            <div class=\"footer-section\">
                <h3>À Propos</h3>
                <ul>
                    <li><a href=\"#\">Qui sommes-nous ?</a></li>
                    <li><a href=\"#\">Notre mission</a></li>
                    <li><a href=\"#\">Contactez-nous</a></li>
                </ul>
            </div>

            <div class=\"footer-section\">
                <h3>Catégories</h3>
                <ul>
                    <li><a href=\"#\">Animaux</a></li>
                    <li><a href=\"#\">Nourriture</a></li>
                    <li><a href=\"#\">Accessoires</a></li>
                    <li><a href=\"#\">Vétérinaires</a></li>
                </ul>
            </div>

            <div class=\"footer-section\">
                <h3>Service Client</h3>
                <ul>
                    <li><a href=\"#\">FAQ</a></li>
                    <li><a href=\"#\">Livraison</a></li>
                    <li><a href=\"#\">Retours</a></li>
                    <li><a href=\"#\">Garantie</a></li>
                </ul>
            </div>

            <div class=\"footer-section\">
                <h3>Suivez-nous</h3>
                <div class=\"social-icons\">
                    <a href=\"#\" title=\"Facebook\"><i class=\"fab fa-facebook\"></i></a>
                    <a href=\"#\" title=\"Instagram\"><i class=\"fab fa-instagram\"></i></a>
                    <a href=\"#\" title=\"Twitter\"><i class=\"fab fa-twitter\"></i></a>
                    <a href=\"#\" title=\"YouTube\"><i class=\"fab fa-youtube\"></i></a>
                </div>
            </div>
        </div>

        <div class=\"footer-bottom\">
            <p>&copy; 2025 HayawenTN. Tous droits réservés.</p>
        </div>
    </footer>

 
</body>
</html>", "base.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\base.html.twig");
    }
}
