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

/* admin/annonces.html.twig */
class __TwigTemplate_f73fec2ff74a0b475b4d1c68fd3f930b11921951456465006369ba38fd3053a4 extends Template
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
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/annonces.html.twig"));

        $this->parent = $this->loadTemplate("admin/base_admin.html.twig", "admin/annonces.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Gestion Annonces - Admin";
        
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
    <h1>📢 Gestion des Annonces</h1>
</div>

<div class=\"stats-cards\">
    <div class=\"stat-mini\">
        <div class=\"stat-mini-icon\" style=\"background: #fff3cd; color: #856404;\">⏳</div>
        <div>
            <div class=\"stat-mini-value\">";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, (isset($context["annonces"]) || array_key_exists("annonces", $context) ? $context["annonces"] : (function () { throw new RuntimeError('Variable "annonces" does not exist.', 14, $this->source); })()), function ($__a__) use ($context, $macros) { $context["a"] = $__a__; return (0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 14, $this->source); })()), "statut", [], "any", false, false, false, 14), "en_attente")); })), "html", null, true);
        yield "</div>
            <div class=\"stat-mini-label\">En attente</div>
        </div>
    </div>
    <div class=\"stat-mini\">
        <div class=\"stat-mini-icon\" style=\"background: #d4edda; color: #155724;\">✓</div>
        <div>
            <div class=\"stat-mini-value\">";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, (isset($context["annonces"]) || array_key_exists("annonces", $context) ? $context["annonces"] : (function () { throw new RuntimeError('Variable "annonces" does not exist.', 21, $this->source); })()), function ($__a__) use ($context, $macros) { $context["a"] = $__a__; return (0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 21, $this->source); })()), "statut", [], "any", false, false, false, 21), "accepte")); })), "html", null, true);
        yield "</div>
            <div class=\"stat-mini-label\">Acceptées</div>
        </div>
    </div>
    <div class=\"stat-mini\">
        <div class=\"stat-mini-icon\" style=\"background: #f8d7da; color: #721c24;\">✗</div>
        <div>
            <div class=\"stat-mini-value\">";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, (isset($context["annonces"]) || array_key_exists("annonces", $context) ? $context["annonces"] : (function () { throw new RuntimeError('Variable "annonces" does not exist.', 28, $this->source); })()), function ($__a__) use ($context, $macros) { $context["a"] = $__a__; return (0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 28, $this->source); })()), "statut", [], "any", false, false, false, 28), "refuse")); })), "html", null, true);
        yield "</div>
            <div class=\"stat-mini-label\">Refusées</div>
        </div>
    </div>
</div>

<div class=\"data-card\">
    <div class=\"data-card-header\">
        <div class=\"search-filter\">
            <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher...\" onkeyup=\"filterTable()\">
            <select id=\"typeFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les types</option>
                <option value=\"animal\">Animal</option>
                <option value=\"nourriture\">Nourriture</option>
                <option value=\"accessoire\">Accessoire</option>
            </select>
            <select id=\"statutFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les statuts</option>
                <option value=\"en_attente\">En attente</option>
                <option value=\"accepte\">Accepté</option>
                <option value=\"refuse\">Refusé</option>
            </select>
        </div>
    </div>

    <table class=\"data-table\" id=\"annoncesTable\">
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Titre</th>
                <th>Type</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            ";
        // line 69
        if ((1 === CoreExtension::compare(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["annonces"]) || array_key_exists("annonces", $context) ? $context["annonces"] : (function () { throw new RuntimeError('Variable "annonces" does not exist.', 69, $this->source); })())), 0))) {
            // line 70
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["annonces"]) || array_key_exists("annonces", $context) ? $context["annonces"] : (function () { throw new RuntimeError('Variable "annonces" does not exist.', 70, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["annonce"]) {
                // line 71
                yield "                <tr>
                    <td>#";
                // line 72
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "id", [], "any", false, false, false, 72), "html", null, true);
                yield "</td>
                    <td>
                        <div class=\"user-cell\">
                            <div class=\"user-avatar-small\">
                                ";
                // line 76
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "user", [], "any", false, false, false, 76), "prenom", [], "any", false, false, false, 76)), "html", null, true);
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "user", [], "any", false, false, false, 76), "nom", [], "any", false, false, false, 76)), "html", null, true);
                yield "
                            </div>
                            <div>
                                <strong>";
                // line 79
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "user", [], "any", false, false, false, 79), "prenom", [], "any", false, false, false, 79), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "user", [], "any", false, false, false, 79), "nom", [], "any", false, false, false, 79), "html", null, true);
                yield "</strong><br>
                                <small>";
                // line 80
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "user", [], "any", false, false, false, 80), "email", [], "any", false, false, false, 80), "html", null, true);
                yield "</small>
                            </div>
                        </div>
                    </td>
                    <td><strong>";
                // line 84
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "titre", [], "any", false, false, false, 84), "html", null, true);
                yield "</strong></td>
                    <td><span class=\"badge badge-info\">";
                // line 85
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "type", [], "any", false, false, false, 85), "html", null, true);
                yield "</span></td>
                    <td>";
                // line 86
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "categorie", [], "any", true, true, false, 86)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "categorie", [], "any", false, false, false, 86), "N/A")) : ("N/A")), "html", null, true);
                yield "</td>
                    <td><strong>";
                // line 87
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "prix", [], "any", false, false, false, 87), 3, ".", " "), "html", null, true);
                yield " DT</strong></td>
                    <td>";
                // line 88
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "stock", [], "any", false, false, false, 88), "html", null, true);
                yield "</td>
                    <td>";
                // line 89
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "dateCreation", [], "any", false, false, false, 89), "d/m/Y H:i"), "html", null, true);
                yield "</td>
                    <td>
                        ";
                // line 91
                if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "statut", [], "any", false, false, false, 91), "en_attente"))) {
                    // line 92
                    yield "                            <span class=\"badge badge-warning\">⏳ En attente</span>
                        ";
                } elseif ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source,                 // line 93
$context["annonce"], "statut", [], "any", false, false, false, 93), "accepte"))) {
                    // line 94
                    yield "                            <span class=\"badge badge-success\">✓ Acceptée</span>
                        ";
                } else {
                    // line 96
                    yield "                            <span class=\"badge badge-danger\">✗ Refusée</span>
                        ";
                }
                // line 98
                yield "                    </td>
                    <td>
                        ";
                // line 100
                if ((0 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "statut", [], "any", false, false, false, 100), "en_attente"))) {
                    // line 101
                    yield "                            <div class=\"action-buttons\">
                                <button class=\"btn-icon btn-accept\" onclick=\"accepterAnnonce(";
                    // line 102
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "id", [], "any", false, false, false, 102), "html", null, true);
                    yield ")\" title=\"Accepter\">
                                    <i class=\"fas fa-check\"></i>
                                </button>
                                <button class=\"btn-icon btn-refuse\" onclick=\"refuserAnnonce(";
                    // line 105
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["annonce"], "id", [], "any", false, false, false, 105), "html", null, true);
                    yield ")\" title=\"Refuser\">
                                    <i class=\"fas fa-times\"></i>
                                </button>
                            </div>
                        ";
                } else {
                    // line 110
                    yield "                            <span class=\"badge badge-info\">Traité</span>
                        ";
                }
                // line 112
                yield "                    </td>
                </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['annonce'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 115
            yield "            ";
        } else {
            // line 116
            yield "                <tr>
                    <td colspan=\"10\" class=\"empty-state\">
                        <i class=\"fas fa-bullhorn\" style=\"font-size: 48px; color: #ccc;\"></i>
                        <p>Aucune annonce trouvée</p>
                    </td>
                </tr>
            ";
        }
        // line 123
        yield "        </tbody>
    </table>
</div>

<style>
    .page-header { margin-bottom: 30px; }
    .page-header h1 { font-size: 28px; color: #333; }
    
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-mini {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .stat-mini-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-mini-value {
        font-size: 28px;
        font-weight: bold;
        color: #333;
    }

    .stat-mini-label {
        font-size: 13px;
        color: #666;
    }

    .data-card { background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
    .data-card-header { padding: 20px 25px; border-bottom: 2px solid #f0f0f0; }
    .search-filter { display: flex; gap: 15px; }
    .search-filter input, .search-filter select { padding: 10px 15px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; }
    .search-filter input { width: 300px; }
    
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead { background: #f8f9fa; }
    .data-table th { padding: 15px; text-align: left; font-size: 12px; font-weight: 600; color: #666; text-transform: uppercase; }
    .data-table td { padding: 15px; border-bottom: 1px solid #f0f0f0; }
    .data-table tr:hover { background: #f8f9fa; }
    
    .user-cell { display: flex; align-items: center; gap: 10px; }
    .user-avatar-small { width: 40px; height: 40px; border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px; }
    
    .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .badge-success { background: #d4edda; color: #155724; }
    .badge-warning { background: #fff3cd; color: #856404; }
    .badge-danger { background: #f8d7da; color: #721c24; }
    .badge-info { background: #d1ecf1; color: #0c5460; }
    
    .action-buttons { display: flex; gap: 8px; }
    .btn-icon { width: 35px; height: 35px; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
    .btn-accept { background: #d4edda; color: #155724; }
    .btn-accept:hover { background: #28a745; color: white; }
    .btn-refuse { background: #ffebee; color: #c62828; }
    .btn-refuse:hover { background: #c62828; color: white; }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
</style>

<script>
function accepterAnnonce(id) {
    if (confirm('Accepter cette annonce ?\\nElle sera ajoutée au catalogue.')) {
        window.location.href = `/admin/annonce/accepter/\${id}`;
    }
}

function refuserAnnonce(id) {
    if (confirm('Refuser cette annonce ?')) {
        window.location.href = `/admin/annonce/refuser/\${id}`;
    }
}

function filterTable() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const typeValue = document.getElementById('typeFilter').value.toLowerCase();
    const statutValue = document.getElementById('statutFilter').value.toLowerCase();
    const rows = document.getElementById('annoncesTable').getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const titre = rows[i].cells[2].textContent.toLowerCase();
        const type = rows[i].cells[3].textContent.toLowerCase();
        const statut = rows[i].cells[8].textContent.toLowerCase();
        
        const matchSearch = titre.includes(searchValue);
        const matchType = typeValue === '' || type.includes(typeValue);
        const matchStatut = statutValue === '' || statut.includes(statutValue);
        
        rows[i].style.display = (matchSearch && matchType && matchStatut) ? '' : 'none';
    }
}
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
        return "admin/annonces.html.twig";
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
        return array (  273 => 123,  264 => 116,  261 => 115,  253 => 112,  249 => 110,  241 => 105,  235 => 102,  232 => 101,  230 => 100,  226 => 98,  222 => 96,  218 => 94,  216 => 93,  213 => 92,  211 => 91,  206 => 89,  202 => 88,  198 => 87,  194 => 86,  190 => 85,  186 => 84,  179 => 80,  173 => 79,  166 => 76,  159 => 72,  156 => 71,  151 => 70,  149 => 69,  105 => 28,  95 => 21,  85 => 14,  75 => 6,  68 => 5,  54 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Gestion Annonces - Admin{% endblock %}

{% block admin_content %}
<div class=\"page-header\">
    <h1>📢 Gestion des Annonces</h1>
</div>

<div class=\"stats-cards\">
    <div class=\"stat-mini\">
        <div class=\"stat-mini-icon\" style=\"background: #fff3cd; color: #856404;\">⏳</div>
        <div>
            <div class=\"stat-mini-value\">{{ annonces|filter(a => a.statut == 'en_attente')|length }}</div>
            <div class=\"stat-mini-label\">En attente</div>
        </div>
    </div>
    <div class=\"stat-mini\">
        <div class=\"stat-mini-icon\" style=\"background: #d4edda; color: #155724;\">✓</div>
        <div>
            <div class=\"stat-mini-value\">{{ annonces|filter(a => a.statut == 'accepte')|length }}</div>
            <div class=\"stat-mini-label\">Acceptées</div>
        </div>
    </div>
    <div class=\"stat-mini\">
        <div class=\"stat-mini-icon\" style=\"background: #f8d7da; color: #721c24;\">✗</div>
        <div>
            <div class=\"stat-mini-value\">{{ annonces|filter(a => a.statut == 'refuse')|length }}</div>
            <div class=\"stat-mini-label\">Refusées</div>
        </div>
    </div>
</div>

<div class=\"data-card\">
    <div class=\"data-card-header\">
        <div class=\"search-filter\">
            <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher...\" onkeyup=\"filterTable()\">
            <select id=\"typeFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les types</option>
                <option value=\"animal\">Animal</option>
                <option value=\"nourriture\">Nourriture</option>
                <option value=\"accessoire\">Accessoire</option>
            </select>
            <select id=\"statutFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les statuts</option>
                <option value=\"en_attente\">En attente</option>
                <option value=\"accepte\">Accepté</option>
                <option value=\"refuse\">Refusé</option>
            </select>
        </div>
    </div>

    <table class=\"data-table\" id=\"annoncesTable\">
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Titre</th>
                <th>Type</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {% if annonces|length > 0 %}
                {% for annonce in annonces %}
                <tr>
                    <td>#{{ annonce.id }}</td>
                    <td>
                        <div class=\"user-cell\">
                            <div class=\"user-avatar-small\">
                                {{ annonce.user.prenom|first }}{{ annonce.user.nom|first }}
                            </div>
                            <div>
                                <strong>{{ annonce.user.prenom }} {{ annonce.user.nom }}</strong><br>
                                <small>{{ annonce.user.email }}</small>
                            </div>
                        </div>
                    </td>
                    <td><strong>{{ annonce.titre }}</strong></td>
                    <td><span class=\"badge badge-info\">{{ annonce.type }}</span></td>
                    <td>{{ annonce.categorie|default('N/A') }}</td>
                    <td><strong>{{ annonce.prix|number_format(3, '.', ' ') }} DT</strong></td>
                    <td>{{ annonce.stock }}</td>
                    <td>{{ annonce.dateCreation|date('d/m/Y H:i') }}</td>
                    <td>
                        {% if annonce.statut == 'en_attente' %}
                            <span class=\"badge badge-warning\">⏳ En attente</span>
                        {% elseif annonce.statut == 'accepte' %}
                            <span class=\"badge badge-success\">✓ Acceptée</span>
                        {% else %}
                            <span class=\"badge badge-danger\">✗ Refusée</span>
                        {% endif %}
                    </td>
                    <td>
                        {% if annonce.statut == 'en_attente' %}
                            <div class=\"action-buttons\">
                                <button class=\"btn-icon btn-accept\" onclick=\"accepterAnnonce({{ annonce.id }})\" title=\"Accepter\">
                                    <i class=\"fas fa-check\"></i>
                                </button>
                                <button class=\"btn-icon btn-refuse\" onclick=\"refuserAnnonce({{ annonce.id }})\" title=\"Refuser\">
                                    <i class=\"fas fa-times\"></i>
                                </button>
                            </div>
                        {% else %}
                            <span class=\"badge badge-info\">Traité</span>
                        {% endif %}
                    </td>
                </tr>
                {% endfor %}
            {% else %}
                <tr>
                    <td colspan=\"10\" class=\"empty-state\">
                        <i class=\"fas fa-bullhorn\" style=\"font-size: 48px; color: #ccc;\"></i>
                        <p>Aucune annonce trouvée</p>
                    </td>
                </tr>
            {% endif %}
        </tbody>
    </table>
</div>

<style>
    .page-header { margin-bottom: 30px; }
    .page-header h1 { font-size: 28px; color: #333; }
    
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-mini {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .stat-mini-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-mini-value {
        font-size: 28px;
        font-weight: bold;
        color: #333;
    }

    .stat-mini-label {
        font-size: 13px;
        color: #666;
    }

    .data-card { background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
    .data-card-header { padding: 20px 25px; border-bottom: 2px solid #f0f0f0; }
    .search-filter { display: flex; gap: 15px; }
    .search-filter input, .search-filter select { padding: 10px 15px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; }
    .search-filter input { width: 300px; }
    
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead { background: #f8f9fa; }
    .data-table th { padding: 15px; text-align: left; font-size: 12px; font-weight: 600; color: #666; text-transform: uppercase; }
    .data-table td { padding: 15px; border-bottom: 1px solid #f0f0f0; }
    .data-table tr:hover { background: #f8f9fa; }
    
    .user-cell { display: flex; align-items: center; gap: 10px; }
    .user-avatar-small { width: 40px; height: 40px; border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 14px; }
    
    .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .badge-success { background: #d4edda; color: #155724; }
    .badge-warning { background: #fff3cd; color: #856404; }
    .badge-danger { background: #f8d7da; color: #721c24; }
    .badge-info { background: #d1ecf1; color: #0c5460; }
    
    .action-buttons { display: flex; gap: 8px; }
    .btn-icon { width: 35px; height: 35px; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
    .btn-accept { background: #d4edda; color: #155724; }
    .btn-accept:hover { background: #28a745; color: white; }
    .btn-refuse { background: #ffebee; color: #c62828; }
    .btn-refuse:hover { background: #c62828; color: white; }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
</style>

<script>
function accepterAnnonce(id) {
    if (confirm('Accepter cette annonce ?\\nElle sera ajoutée au catalogue.')) {
        window.location.href = `/admin/annonce/accepter/\${id}`;
    }
}

function refuserAnnonce(id) {
    if (confirm('Refuser cette annonce ?')) {
        window.location.href = `/admin/annonce/refuser/\${id}`;
    }
}

function filterTable() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const typeValue = document.getElementById('typeFilter').value.toLowerCase();
    const statutValue = document.getElementById('statutFilter').value.toLowerCase();
    const rows = document.getElementById('annoncesTable').getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const titre = rows[i].cells[2].textContent.toLowerCase();
        const type = rows[i].cells[3].textContent.toLowerCase();
        const statut = rows[i].cells[8].textContent.toLowerCase();
        
        const matchSearch = titre.includes(searchValue);
        const matchType = typeValue === '' || type.includes(typeValue);
        const matchStatut = statutValue === '' || statut.includes(statutValue);
        
        rows[i].style.display = (matchSearch && matchType && matchStatut) ? '' : 'none';
    }
}
</script>
{% endblock %}", "admin/annonces.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\admin\\annonces.html.twig");
    }
}
