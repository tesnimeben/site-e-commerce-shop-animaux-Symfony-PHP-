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

/* admin/profile.html.twig */
class __TwigTemplate_e29e0ffc8d08800f87b41008cccad89301b4a25b521346b6a735065648d9386b extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'admin_content' => [$this, 'block_admin_content'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "admin/base_admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/profile.html.twig"));

        $this->parent = $this->loadTemplate("admin/base_admin.html.twig", "admin/profile.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Mon Profil - Admin";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 5
    public function block_admin_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "admin_content"));

        // line 6
        yield "<div class=\"page-header\">
    <h1>👤 Mon Profil Administrateur</h1>
</div>

<div class=\"profile-container\">
    <div class=\"profile-card\">
        <div class=\"profile-header\">
            <div class=\"profile-avatar-large\">
                ";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 14, $this->source); })()), "user", [], "any", false, false, false, 14), "prenom", [], "any", false, false, false, 14)), "html", null, true);
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 14, $this->source); })()), "user", [], "any", false, false, false, 14), "nom", [], "any", false, false, false, 14)), "html", null, true);
        yield "
            </div>
            <div class=\"profile-header-info\">
                <h2>";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "user", [], "any", false, false, false, 17), "prenom", [], "any", false, false, false, 17), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "user", [], "any", false, false, false, 17), "nom", [], "any", false, false, false, 17), "html", null, true);
        yield "</h2>
                <p class=\"profile-role\">Administrateur</p>
                <p class=\"profile-email\">";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 19, $this->source); })()), "user", [], "any", false, false, false, 19), "email", [], "any", false, false, false, 19), "html", null, true);
        yield "</p>
            </div>
        </div>

        <form class=\"profile-form\" method=\"POST\">
            <h3>📝 Informations Personnelles</h3>
            
            <div class=\"form-grid\">
                <div class=\"form-group\">
                    <label>Prénom</label>
                    <input type=\"text\" name=\"prenom\" value=\"";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 29, $this->source); })()), "user", [], "any", false, false, false, 29), "prenom", [], "any", false, false, false, 29), "html", null, true);
        yield "\" required>
                </div>

                <div class=\"form-group\">
                    <label>Nom</label>
                    <input type=\"text\" name=\"nom\" value=\"";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 34, $this->source); })()), "user", [], "any", false, false, false, 34), "nom", [], "any", false, false, false, 34), "html", null, true);
        yield "\" required>
                </div>

                <div class=\"form-group full-width\">
                    <label>Email</label>
                    <input type=\"email\" name=\"email\" value=\"";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 39, $this->source); })()), "user", [], "any", false, false, false, 39), "email", [], "any", false, false, false, 39), "html", null, true);
        yield "\" required>
                </div>

                <div class=\"form-group\">
                    <label>Téléphone</label>
                    <input type=\"tel\" name=\"telephone\" value=\"";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 44), "telephone", [], "any", true, true, false, 44)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 44), "telephone", [], "any", false, false, false, 44), "")) : ("")), "html", null, true);
        yield "\" placeholder=\"+216 XX XXX XXX\">
                </div>

                <div class=\"form-group full-width\">
                    <label>Adresse</label>
                    <textarea name=\"adresse\" rows=\"3\" placeholder=\"Votre adresse complète\">";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 49), "adresse", [], "any", true, true, false, 49)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 49), "adresse", [], "any", false, false, false, 49), "")) : ("")), "html", null, true);
        yield "</textarea>
                </div>
            </div>

            <h3 style=\"margin-top: 30px;\">🔒 Changer le Mot de Passe</h3>
            
            <div class=\"form-grid\">
                <div class=\"form-group\">
                    <label>Ancien mot de passe</label>
                    <input type=\"password\" name=\"old_password\" placeholder=\"••••••••\">
                </div>

                <div class=\"form-group\">
                    <label>Nouveau mot de passe</label>
                    <input type=\"password\" name=\"new_password\" placeholder=\"••••••••\">
                </div>

                <div class=\"form-group\">
                    <label>Confirmer nouveau mot de passe</label>
                    <input type=\"password\" name=\"confirm_password\" placeholder=\"••••••••\">
                </div>
            </div>

            <div class=\"form-actions\">
                <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.history.back()\">
                    <i class=\"fas fa-arrow-left\"></i> Retour
                </button>
                <button type=\"submit\" class=\"btn btn-primary\">
                    <i class=\"fas fa-save\"></i> Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>

    <div class=\"info-cards\">
        <div class=\"info-card\">
            <div class=\"info-icon\" style=\"background: #e3f2fd; color: #1976d2;\">
                <i class=\"fas fa-shield-alt\"></i>
            </div>
            <div class=\"info-content\">
                <h4>Sécurité</h4>
                <p>Votre compte est sécurisé</p>
                <small>Dernière connexion: Aujourd'hui</small>
            </div>
        </div>

        <div class=\"info-card\">
            <div class=\"info-icon\" style=\"background: #f3e5f5; color: #7b1fa2;\">
                <i class=\"fas fa-crown\"></i>
            </div>
            <div class=\"info-content\">
                <h4>Rôle</h4>
                <p>Administrateur</p>
                <small>Accès complet au système</small>
            </div>
        </div>

        <div class=\"info-card\">
            <div class=\"info-icon\" style=\"background: #e8f5e9; color: #388e3c;\">
                <i class=\"fas fa-check-circle\"></i>
            </div>
            <div class=\"info-content\">
                <h4>Statut</h4>
                <p>Compte actif</p>
                <small>Membre depuis 2025</small>
            </div>
        </div>
    </div>
</div>

<style>
    .page-header { margin-bottom: 30px; }
    .page-header h1 { font-size: 28px; color: #333; }
    
    .profile-container { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
    
    .profile-card { background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 30px; }
    
    .profile-header { display: flex; align-items: center; gap: 25px; padding-bottom: 30px; border-bottom: 2px solid #f0f0f0; margin-bottom: 30px; }
    
    .profile-avatar-large { width: 100px; height: 100px; border-radius: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 40px; font-weight: bold; box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3); }
    
    .profile-header-info h2 { font-size: 28px; color: #333; margin-bottom: 5px; }
    .profile-role { display: inline-block; padding: 5px 15px; background: #f8d7da; color: #721c24; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; margin-bottom: 10px; }
    .profile-email { color: #666; font-size: 14px; }
    
    .profile-form h3 { font-size: 20px; color: #333; margin-bottom: 20px; }
    
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .form-group { display: flex; flex-direction: column; gap: 8px; }
    .form-group.full-width { grid-column: 1 / -1; }
    .form-group label { font-weight: 600; color: #333; font-size: 14px; }
    .form-group input, .form-group textarea { padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; font-family: inherit; }
    .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #667eea; }
    
    .form-actions { display: flex; justify-content: flex-end; gap: 15px; margin-top: 30px; padding-top: 30px; border-top: 2px solid #f0f0f0; }
    
    .btn { padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; }
    .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4); }
    .btn-secondary { background: #e0e0e0; color: #333; }
    .btn-secondary:hover { background: #d0d0d0; }
    
    .info-cards { display: flex; flex-direction: column; gap: 20px; }
    
    .info-card { background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 20px; display: flex; gap: 15px; transition: all 0.3s; }
    .info-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    
    .info-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    
    .info-content h4 { font-size: 16px; color: #333; margin-bottom: 5px; }
    .info-content p { color: #666; font-size: 14px; margin-bottom: 5px; }
    .info-content small { color: #999; font-size: 12px; }
    
    @media (max-width: 1024px) {
        .profile-container { grid-template-columns: 1fr; }
    }
    
    @media (max-width: 768px) {
        .profile-header { flex-direction: column; text-align: center; }
        .form-grid { grid-template-columns: 1fr; }
    }
</style>

<script>
    document.querySelector('.profile-form').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Sauvegarde du profil à implémenter avec AJAX');
    });
</script>
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/profile.html.twig";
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
        return array (  144 => 49,  136 => 44,  128 => 39,  120 => 34,  112 => 29,  99 => 19,  92 => 17,  85 => 14,  75 => 6,  68 => 5,  54 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Mon Profil - Admin{% endblock %}

{% block admin_content %}
<div class=\"page-header\">
    <h1>👤 Mon Profil Administrateur</h1>
</div>

<div class=\"profile-container\">
    <div class=\"profile-card\">
        <div class=\"profile-header\">
            <div class=\"profile-avatar-large\">
                {{ app.user.prenom|first }}{{ app.user.nom|first }}
            </div>
            <div class=\"profile-header-info\">
                <h2>{{ app.user.prenom }} {{ app.user.nom }}</h2>
                <p class=\"profile-role\">Administrateur</p>
                <p class=\"profile-email\">{{ app.user.email }}</p>
            </div>
        </div>

        <form class=\"profile-form\" method=\"POST\">
            <h3>📝 Informations Personnelles</h3>
            
            <div class=\"form-grid\">
                <div class=\"form-group\">
                    <label>Prénom</label>
                    <input type=\"text\" name=\"prenom\" value=\"{{ app.user.prenom }}\" required>
                </div>

                <div class=\"form-group\">
                    <label>Nom</label>
                    <input type=\"text\" name=\"nom\" value=\"{{ app.user.nom }}\" required>
                </div>

                <div class=\"form-group full-width\">
                    <label>Email</label>
                    <input type=\"email\" name=\"email\" value=\"{{ app.user.email }}\" required>
                </div>

                <div class=\"form-group\">
                    <label>Téléphone</label>
                    <input type=\"tel\" name=\"telephone\" value=\"{{ app.user.telephone|default('') }}\" placeholder=\"+216 XX XXX XXX\">
                </div>

                <div class=\"form-group full-width\">
                    <label>Adresse</label>
                    <textarea name=\"adresse\" rows=\"3\" placeholder=\"Votre adresse complète\">{{ app.user.adresse|default('') }}</textarea>
                </div>
            </div>

            <h3 style=\"margin-top: 30px;\">🔒 Changer le Mot de Passe</h3>
            
            <div class=\"form-grid\">
                <div class=\"form-group\">
                    <label>Ancien mot de passe</label>
                    <input type=\"password\" name=\"old_password\" placeholder=\"••••••••\">
                </div>

                <div class=\"form-group\">
                    <label>Nouveau mot de passe</label>
                    <input type=\"password\" name=\"new_password\" placeholder=\"••••••••\">
                </div>

                <div class=\"form-group\">
                    <label>Confirmer nouveau mot de passe</label>
                    <input type=\"password\" name=\"confirm_password\" placeholder=\"••••••••\">
                </div>
            </div>

            <div class=\"form-actions\">
                <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.history.back()\">
                    <i class=\"fas fa-arrow-left\"></i> Retour
                </button>
                <button type=\"submit\" class=\"btn btn-primary\">
                    <i class=\"fas fa-save\"></i> Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>

    <div class=\"info-cards\">
        <div class=\"info-card\">
            <div class=\"info-icon\" style=\"background: #e3f2fd; color: #1976d2;\">
                <i class=\"fas fa-shield-alt\"></i>
            </div>
            <div class=\"info-content\">
                <h4>Sécurité</h4>
                <p>Votre compte est sécurisé</p>
                <small>Dernière connexion: Aujourd'hui</small>
            </div>
        </div>

        <div class=\"info-card\">
            <div class=\"info-icon\" style=\"background: #f3e5f5; color: #7b1fa2;\">
                <i class=\"fas fa-crown\"></i>
            </div>
            <div class=\"info-content\">
                <h4>Rôle</h4>
                <p>Administrateur</p>
                <small>Accès complet au système</small>
            </div>
        </div>

        <div class=\"info-card\">
            <div class=\"info-icon\" style=\"background: #e8f5e9; color: #388e3c;\">
                <i class=\"fas fa-check-circle\"></i>
            </div>
            <div class=\"info-content\">
                <h4>Statut</h4>
                <p>Compte actif</p>
                <small>Membre depuis 2025</small>
            </div>
        </div>
    </div>
</div>

<style>
    .page-header { margin-bottom: 30px; }
    .page-header h1 { font-size: 28px; color: #333; }
    
    .profile-container { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
    
    .profile-card { background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 30px; }
    
    .profile-header { display: flex; align-items: center; gap: 25px; padding-bottom: 30px; border-bottom: 2px solid #f0f0f0; margin-bottom: 30px; }
    
    .profile-avatar-large { width: 100px; height: 100px; border-radius: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 40px; font-weight: bold; box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3); }
    
    .profile-header-info h2 { font-size: 28px; color: #333; margin-bottom: 5px; }
    .profile-role { display: inline-block; padding: 5px 15px; background: #f8d7da; color: #721c24; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; margin-bottom: 10px; }
    .profile-email { color: #666; font-size: 14px; }
    
    .profile-form h3 { font-size: 20px; color: #333; margin-bottom: 20px; }
    
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .form-group { display: flex; flex-direction: column; gap: 8px; }
    .form-group.full-width { grid-column: 1 / -1; }
    .form-group label { font-weight: 600; color: #333; font-size: 14px; }
    .form-group input, .form-group textarea { padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; font-family: inherit; }
    .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #667eea; }
    
    .form-actions { display: flex; justify-content: flex-end; gap: 15px; margin-top: 30px; padding-top: 30px; border-top: 2px solid #f0f0f0; }
    
    .btn { padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; }
    .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4); }
    .btn-secondary { background: #e0e0e0; color: #333; }
    .btn-secondary:hover { background: #d0d0d0; }
    
    .info-cards { display: flex; flex-direction: column; gap: 20px; }
    
    .info-card { background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 20px; display: flex; gap: 15px; transition: all 0.3s; }
    .info-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    
    .info-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    
    .info-content h4 { font-size: 16px; color: #333; margin-bottom: 5px; }
    .info-content p { color: #666; font-size: 14px; margin-bottom: 5px; }
    .info-content small { color: #999; font-size: 12px; }
    
    @media (max-width: 1024px) {
        .profile-container { grid-template-columns: 1fr; }
    }
    
    @media (max-width: 768px) {
        .profile-header { flex-direction: column; text-align: center; }
        .form-grid { grid-template-columns: 1fr; }
    }
</style>

<script>
    document.querySelector('.profile-form').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Sauvegarde du profil à implémenter avec AJAX');
    });
</script>
{% endblock %}", "admin/profile.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\admin\\profile.html.twig");
    }
}
