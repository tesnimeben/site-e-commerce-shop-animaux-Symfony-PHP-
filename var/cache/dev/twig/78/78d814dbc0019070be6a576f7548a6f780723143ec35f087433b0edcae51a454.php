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

/* home/index.html.twig */
class __TwigTemplate_d4085f753bab46ef43dccd7e0c4175fce060f05ec1fccd7caafc3752dd67f01c extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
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
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "home/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Accueil - HayawenTN";
        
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
 <link rel=\"stylesheet\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/style.css"), "html", null, true);
        yield "\">
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 9
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 10
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield " ";
        // line 11
        yield "    <script src=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("js/app.js"), "html", null, true);
        yield "\"></script>
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 14
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 15
        yield "<div class=\"block\">
<!-- BANNIÈRE HERO -->
<section class=\"hero-banner\">
    <div class=\"banner-slider\">
        <img src=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/affiche/banner1.png"), "html", null, true);
        yield "\" alt=\"Banner 1\" class=\"banner-slide active\">
        <img src=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/affiche/banner2.png"), "html", null, true);
        yield "\" alt=\"Banner 2\" class=\"banner-slide\">
        <img src=\"";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/affiche/banner3.png"), "html", null, true);
        yield "\" alt=\"Banner 3\" class=\"banner-slide\">
    </div>
    <div class=\"banner-controls\">
        <!-- Les attributs onclick appellent les fonctions globales exposées dans le JS -->
        <button class=\"banner-arrow\" onclick=\"previousBanner()\">
            <i class=\"fas fa-chevron-left\"></i>
        </button>
        <button class=\"banner-arrow\" onclick=\"nextBanner()\">
            <i class=\"fas fa-chevron-right\"></i>
        </button>
    </div>
    
</section>

<!-- TOP CATÉGORIES -->
<section class=\"top-categories\">
    <div class=\"section-title\">
        <h2>Top Categorie</h2>
    </div>

    <div class=\"categories-grid\">
        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-nourriture-chien\">
                <img src=\"";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Nourriture/chat1.jpg"), "html", null, true);
        yield "\" alt=\"Nourriture Chien\">
            </div>
            <h3 class=\"cat-nourriture-chien\">nourriture chien</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-lapin\">
                <img src=\"";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Animaux/lapin1.jpg"), "html", null, true);
        yield "\" alt=\"Lapin\">
            </div>
            <h3 class=\"cat-lapin\">lapin</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-chat\">
                <img src=\"";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Animaux/chat3.jpg"), "html", null, true);
        yield "\" alt=\"Chat\">
            </div>
            <h3 class=\"cat-chat\">chat</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-nourriture-chat\">
                <img src=\"";
        // line 65
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Nourriture/chat3.jpg"), "html", null, true);
        yield "\" alt=\"Nourriture Chat\">
            </div>
            <h3 class=\"cat-nourriture-chat\">nourriture chat</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-chien\">
                <img src=\"";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Animaux/chien1.png"), "html", null, true);
        yield "\" alt=\"Chien\">
            </div>
            <h3 class=\"cat-chien\">chien</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-sac\">
                <img src=\"";
        // line 79
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/accessoires/sac1.jpg"), "html", null, true);
        yield "\" alt=\"Sac\">
            </div>
            <h3 class=\"cat-sac\">sac</h3>
        </a>
    </div>

    <div class=\"category-divider\"></div>
</section>

<!-- GRILLE PROMOTIONNELLE -->
<section class=\"promo-grid\">
    <div class=\"promo-item\">
        <img src=\"";
        // line 91
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/affiche/soled1.jpg"), "html", null, true);
        yield "\" alt=\"Promo 1\">
    </div>
    <div class=\"promo-item\">
        <img src=\"";
        // line 94
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/affiche/soled2.jpg"), "html", null, true);
        yield "\" alt=\"Promo 2\">
    </div>
    <div class=\"promo-item\">
        <img src=\"";
        // line 97
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/affiche/soled4.jpg"), "html", null, true);
        yield "\" alt=\"Promo 4\">
    </div>
    <div class=\"promo-item\">
        <img src=\"";
        // line 100
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/affiche/soled5.jpg"), "html", null, true);
        yield "\" alt=\"Promo 5\">
    </div>
    <div class=\"promo-item\">
        <img src=\"";
        // line 103
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/affiche/soled3.png"), "html", null, true);
        yield "\" alt=\"Promo 6\">
    </div>
    <div class=\"promo-item\">
        <img src=\"";
        // line 106
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/affiche/soled6.jpg"), "html", null, true);
        yield "\" alt=\"Promo 7\">
    </div>
</section>

<!-- SECTION ANIMAUX -->
<section class=\"animals-section\">
    <div class=\"product-tabs\">
        <button class=\"product-tab active\" onclick=\"switchTab('animaux')\">Animaux</button>
        <button class=\"product-tab\" onclick=\"switchTab('nourriture')\">Nourriture</button>
        <button class=\"product-tab\" onclick=\"switchTab('accessoires')\">Accessoires</button>
    </div>

    <div id=\"animaux-content\" class=\"products-grid\">
        <div class=\"product-card \">
            <div class=\"product-image\">
                <img src=\"";
        // line 121
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Animaux/chien1.png"), "html", null, true);
        yield "\" alt=\"Chien\">
            </div>
            <div class=\"product-info\">
                <h3 class=\"product-name\">chien</h3>
                <button class=\"add-to-cart-btn\">ajoute au pannier</button>
            </div>
        </div>

        <div class=\"product-card\">
            <div class=\"product-image\">
                <img src=\"";
        // line 131
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Animaux/chat3.jpg"), "html", null, true);
        yield "\" alt=\"Chat\">
            </div>
            <div class=\"product-info\">
                <h3 class=\"product-name\">chat</h3>
                <button class=\"add-to-cart-btn\">ajoute au pannier</button>
            </div>
        </div>

        <div class=\"product-card\">
            <div class=\"product-image\">
                <img src=\"";
        // line 141
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Animaux/lapin1.jpg"), "html", null, true);
        yield "\" alt=\"Lapin Bélier\">
            </div>
            <div class=\"product-info\">
                <h3 class=\"product-name\">lapin bélier</h3>
                <button class=\"add-to-cart-btn\">ajoute au pannier</button>
            </div>
        </div>

        <div class=\"product-card\">
            <div class=\"product-image\">
                <img src=\"";
        // line 151
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("image/Animaux/hamestrou.jpg"), "html", null, true);
        yield "\" alt=\"Hamster\">
            </div>
            <div class=\"product-info\">
                <h3 class=\"product-name\">hamestro</h3>
                <button class=\"add-to-cart-btn\">ajoute au pannier</button>
            </div>
        </div>
    </div>
</section>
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
        return "home/index.html.twig";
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
        return array (  312 => 151,  299 => 141,  286 => 131,  273 => 121,  255 => 106,  249 => 103,  243 => 100,  237 => 97,  231 => 94,  225 => 91,  210 => 79,  200 => 72,  190 => 65,  180 => 58,  170 => 51,  160 => 44,  134 => 21,  130 => 20,  126 => 19,  120 => 15,  113 => 14,  102 => 11,  98 => 10,  91 => 9,  81 => 7,  77 => 6,  70 => 5,  56 => 3,  39 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Accueil - HayawenTN{% endblock %}

{% block stylesheets %}
{{ parent() }}
 <link rel=\"stylesheet\" href=\"{{ asset('css/style.css') }}\">
{% endblock %}
{% block javascripts %}
    {{ parent() }} {# Pour inclure le contenu du bloc parent #}
    <script src=\"{{ asset('js/app.js') }}\"></script>
{% endblock %}

{% block body %}
<div class=\"block\">
<!-- BANNIÈRE HERO -->
<section class=\"hero-banner\">
    <div class=\"banner-slider\">
        <img src=\"{{ asset('image/affiche/banner1.png') }}\" alt=\"Banner 1\" class=\"banner-slide active\">
        <img src=\"{{ asset('image/affiche/banner2.png') }}\" alt=\"Banner 2\" class=\"banner-slide\">
        <img src=\"{{ asset('image/affiche/banner3.png') }}\" alt=\"Banner 3\" class=\"banner-slide\">
    </div>
    <div class=\"banner-controls\">
        <!-- Les attributs onclick appellent les fonctions globales exposées dans le JS -->
        <button class=\"banner-arrow\" onclick=\"previousBanner()\">
            <i class=\"fas fa-chevron-left\"></i>
        </button>
        <button class=\"banner-arrow\" onclick=\"nextBanner()\">
            <i class=\"fas fa-chevron-right\"></i>
        </button>
    </div>
    
</section>

<!-- TOP CATÉGORIES -->
<section class=\"top-categories\">
    <div class=\"section-title\">
        <h2>Top Categorie</h2>
    </div>

    <div class=\"categories-grid\">
        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-nourriture-chien\">
                <img src=\"{{ asset('image/Nourriture/chat1.jpg') }}\" alt=\"Nourriture Chien\">
            </div>
            <h3 class=\"cat-nourriture-chien\">nourriture chien</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-lapin\">
                <img src=\"{{ asset('image/Animaux/lapin1.jpg') }}\" alt=\"Lapin\">
            </div>
            <h3 class=\"cat-lapin\">lapin</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-chat\">
                <img src=\"{{ asset('image/Animaux/chat3.jpg') }}\" alt=\"Chat\">
            </div>
            <h3 class=\"cat-chat\">chat</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-nourriture-chat\">
                <img src=\"{{ asset('image/Nourriture/chat3.jpg') }}\" alt=\"Nourriture Chat\">
            </div>
            <h3 class=\"cat-nourriture-chat\">nourriture chat</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-chien\">
                <img src=\"{{ asset('image/Animaux/chien1.png') }}\" alt=\"Chien\">
            </div>
            <h3 class=\"cat-chien\">chien</h3>
        </a>

        <a href=\"#\" class=\"category-card\">
            <div class=\"category-icon cat-sac\">
                <img src=\"{{ asset('image/accessoires/sac1.jpg') }}\" alt=\"Sac\">
            </div>
            <h3 class=\"cat-sac\">sac</h3>
        </a>
    </div>

    <div class=\"category-divider\"></div>
</section>

<!-- GRILLE PROMOTIONNELLE -->
<section class=\"promo-grid\">
    <div class=\"promo-item\">
        <img src=\"{{ asset('image/affiche/soled1.jpg') }}\" alt=\"Promo 1\">
    </div>
    <div class=\"promo-item\">
        <img src=\"{{ asset('image/affiche/soled2.jpg') }}\" alt=\"Promo 2\">
    </div>
    <div class=\"promo-item\">
        <img src=\"{{ asset('image/affiche/soled4.jpg') }}\" alt=\"Promo 4\">
    </div>
    <div class=\"promo-item\">
        <img src=\"{{ asset('image/affiche/soled5.jpg') }}\" alt=\"Promo 5\">
    </div>
    <div class=\"promo-item\">
        <img src=\"{{ asset('image/affiche/soled3.png') }}\" alt=\"Promo 6\">
    </div>
    <div class=\"promo-item\">
        <img src=\"{{ asset('image/affiche/soled6.jpg') }}\" alt=\"Promo 7\">
    </div>
</section>

<!-- SECTION ANIMAUX -->
<section class=\"animals-section\">
    <div class=\"product-tabs\">
        <button class=\"product-tab active\" onclick=\"switchTab('animaux')\">Animaux</button>
        <button class=\"product-tab\" onclick=\"switchTab('nourriture')\">Nourriture</button>
        <button class=\"product-tab\" onclick=\"switchTab('accessoires')\">Accessoires</button>
    </div>

    <div id=\"animaux-content\" class=\"products-grid\">
        <div class=\"product-card \">
            <div class=\"product-image\">
                <img src=\"{{ asset('image/Animaux/chien1.png') }}\" alt=\"Chien\">
            </div>
            <div class=\"product-info\">
                <h3 class=\"product-name\">chien</h3>
                <button class=\"add-to-cart-btn\">ajoute au pannier</button>
            </div>
        </div>

        <div class=\"product-card\">
            <div class=\"product-image\">
                <img src=\"{{ asset('image/Animaux/chat3.jpg') }}\" alt=\"Chat\">
            </div>
            <div class=\"product-info\">
                <h3 class=\"product-name\">chat</h3>
                <button class=\"add-to-cart-btn\">ajoute au pannier</button>
            </div>
        </div>

        <div class=\"product-card\">
            <div class=\"product-image\">
                <img src=\"{{ asset('image/Animaux/lapin1.jpg') }}\" alt=\"Lapin Bélier\">
            </div>
            <div class=\"product-info\">
                <h3 class=\"product-name\">lapin bélier</h3>
                <button class=\"add-to-cart-btn\">ajoute au pannier</button>
            </div>
        </div>

        <div class=\"product-card\">
            <div class=\"product-image\">
                <img src=\"{{ asset('image/Animaux/hamestrou.jpg') }}\" alt=\"Hamster\">
            </div>
            <div class=\"product-info\">
                <h3 class=\"product-name\">hamestro</h3>
                <button class=\"add-to-cart-btn\">ajoute au pannier</button>
            </div>
        </div>
    </div>
</section>
</div>

{% endblock %}", "home/index.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\home\\index.html.twig");
    }
}
