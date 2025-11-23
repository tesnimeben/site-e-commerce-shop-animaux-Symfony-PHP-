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

/* admin/nourriture.html.twig */
class __TwigTemplate_5395b5d4c6f2832c69ec82b12db94aa73a2f9cec5e6d70daee15ca9d8a1a1599 extends Template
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
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/nourriture.html.twig"));

        $this->parent = $this->loadTemplate("admin/base_admin.html.twig", "admin/nourriture.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Gestion Nourriture - Admin";
        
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
    <h1>🍖 Gestion de la Nourriture</h1>
    <button class=\"btn btn-primary\" onclick=\"openAddModal()\">
        <i class=\"fas fa-plus\"></i> Ajouter nourriture
    </button>
</div>

<div class=\"data-card\">
    <div class=\"data-card-header\">
        <div class=\"search-filter\">
            <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher...\" onkeyup=\"filterTable()\">
            <select id=\"typeFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les types</option>
                <option value=\"chien\">Pour Chien</option>
                <option value=\"chat\">Pour Chat</option>
                <option value=\"lapin\">Pour Lapin</option>
                <option value=\"oiseau\">Pour Oiseau</option>
            </select>
        </div>
        <div class=\"stats-summary\">
            <span>Total: <strong>";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["nourritures"]) || array_key_exists("nourritures", $context) ? $context["nourritures"] : (function () { throw new RuntimeError('Variable "nourritures" does not exist.', 26, $this->source); })())), "html", null, true);
        yield "</strong></span>
        </div>
    </div>

    <table class=\"data-table\" id=\"nourritureTable\">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Type Animal</th>
                <th>Prix (DT)</th>
                <th>Poids</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            ";
        // line 44
        if ((1 === CoreExtension::compare(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["nourritures"]) || array_key_exists("nourritures", $context) ? $context["nourritures"] : (function () { throw new RuntimeError('Variable "nourritures" does not exist.', 44, $this->source); })())), 0))) {
            // line 45
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["nourritures"]) || array_key_exists("nourritures", $context) ? $context["nourritures"] : (function () { throw new RuntimeError('Variable "nourritures" does not exist.', 45, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["nourriture"]) {
                // line 46
                yield "                <tr>
                    <td>#";
                // line 47
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "id", [], "any", false, false, false, 47), "html", null, true);
                yield "</td>
                    <td>
                        ";
                // line 49
                if (CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "image", [], "any", false, false, false, 49)) {
                    // line 50
                    yield "                            <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("image/Nourriture/" . CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "image", [], "any", false, false, false, 50))), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "nom", [], "any", false, false, false, 50), "html", null, true);
                    yield "\" class=\"table-image\">
                        ";
                } else {
                    // line 52
                    yield "                            <div class=\"no-image\">🍖</div>
                        ";
                }
                // line 54
                yield "                    </td>
                    <td><strong>";
                // line 55
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "nom", [], "any", false, false, false, 55), "html", null, true);
                yield "</strong></td>
                    <td><span class=\"badge badge-info\">";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "typeAnimal", [], "any", false, false, false, 56), "html", null, true);
                yield "</span></td>
                    <td><strong>";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "prix", [], "any", false, false, false, 57), 3, ".", " "), "html", null, true);
                yield "</strong></td>
                    <td>";
                // line 58
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "poids", [], "any", true, true, false, 58)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "poids", [], "any", false, false, false, 58), "N/A")) : ("N/A")), "html", null, true);
                yield "</td>
                    <td>
                        ";
                // line 60
                if ((1 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "stock", [], "any", false, false, false, 60), 10))) {
                    // line 61
                    yield "                            <span class=\"badge badge-success\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "stock", [], "any", false, false, false, 61), "html", null, true);
                    yield "</span>
                        ";
                } elseif ((1 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source,                 // line 62
$context["nourriture"], "stock", [], "any", false, false, false, 62), 0))) {
                    // line 63
                    yield "                            <span class=\"badge badge-warning\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "stock", [], "any", false, false, false, 63), "html", null, true);
                    yield "</span>
                        ";
                } else {
                    // line 65
                    yield "                            <span class=\"badge badge-danger\">0</span>
                        ";
                }
                // line 67
                yield "                    </td>
                    <td>
                        <div class=\"action-buttons\">
                            <button class=\"btn-icon btn-edit\" onclick=\"editItem(";
                // line 70
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "id", [], "any", false, false, false, 70), "html", null, true);
                yield ")\" title=\"Modifier\">
                                <i class=\"fas fa-edit\"></i>
                            </button>
                            <button class=\"btn-icon btn-delete\" onclick=\"deleteItem(";
                // line 73
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "id", [], "any", false, false, false, 73), "html", null, true);
                yield ", '";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["nourriture"], "nom", [], "any", false, false, false, 73), "html", null, true);
                yield "')\" title=\"Supprimer\">
                                <i class=\"fas fa-trash\"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['nourriture'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 80
            yield "            ";
        } else {
            // line 81
            yield "                <tr>
                    <td colspan=\"8\" class=\"empty-state\">
                        <i class=\"fas fa-drumstick-bite\" style=\"font-size: 48px; color: #ccc;\"></i>
                        <p>Aucune nourriture trouvée</p>
                    </td>
                </tr>
            ";
        }
        // line 88
        yield "        </tbody>
    </table>
</div>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .page-header h1 { font-size: 28px; color: #333; }
    .btn { padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; }
    .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4); }
    .data-card { background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
    .data-card-header { padding: 20px 25px; border-bottom: 2px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
    .search-filter { display: flex; gap: 15px; }
    .search-filter input, .search-filter select { padding: 10px 15px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; }
    .search-filter input { width: 300px; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead { background: #f8f9fa; }
    .data-table th { padding: 15px; text-align: left; font-size: 12px; font-weight: 600; color: #666; text-transform: uppercase; }
    .data-table td { padding: 15px; border-bottom: 1px solid #f0f0f0; }
    .data-table tr:hover { background: #f8f9fa; }
    .table-image { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
    .no-image { width: 60px; height: 60px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .badge-success { background: #d4edda; color: #155724; }
    .badge-warning { background: #fff3cd; color: #856404; }
    .badge-danger { background: #f8d7da; color: #721c24; }
    .badge-info { background: #d1ecf1; color: #0c5460; }
    .action-buttons { display: flex; gap: 8px; }
    .btn-icon { width: 35px; height: 35px; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
    .btn-edit { background: #e3f2fd; color: #1976d2; }
    .btn-edit:hover { background: #1976d2; color: white; }
    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
</style>

<script>
function openAddModal() {
    alert('Modal d\\'ajout à implémenter');
}

function editItem(id) {
    alert('Modification de la nourriture #' + id);
}

function deleteItem(id, nom) {
    if (confirm('Supprimer \"' + nom + '\" ?')) {
        alert('Suppression de #' + id);
    }
}

function filterTable() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const typeValue = document.getElementById('typeFilter').value.toLowerCase();
    const rows = document.getElementById('nourritureTable').getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const nom = rows[i].cells[2].textContent.toLowerCase();
        const type = rows[i].cells[3].textContent.toLowerCase();
        const matchSearch = nom.includes(searchValue);
        const matchType = typeValue === '' || type.includes(typeValue);
        rows[i].style.display = (matchSearch && matchType) ? '' : 'none';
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
        return "admin/nourriture.html.twig";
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
        return array (  224 => 88,  215 => 81,  212 => 80,  197 => 73,  191 => 70,  186 => 67,  182 => 65,  176 => 63,  174 => 62,  169 => 61,  167 => 60,  162 => 58,  158 => 57,  154 => 56,  150 => 55,  147 => 54,  143 => 52,  135 => 50,  133 => 49,  128 => 47,  125 => 46,  120 => 45,  118 => 44,  97 => 26,  75 => 6,  68 => 5,  54 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Gestion Nourriture - Admin{% endblock %}

{% block admin_content %}
<div class=\"page-header\">
    <h1>🍖 Gestion de la Nourriture</h1>
    <button class=\"btn btn-primary\" onclick=\"openAddModal()\">
        <i class=\"fas fa-plus\"></i> Ajouter nourriture
    </button>
</div>

<div class=\"data-card\">
    <div class=\"data-card-header\">
        <div class=\"search-filter\">
            <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher...\" onkeyup=\"filterTable()\">
            <select id=\"typeFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les types</option>
                <option value=\"chien\">Pour Chien</option>
                <option value=\"chat\">Pour Chat</option>
                <option value=\"lapin\">Pour Lapin</option>
                <option value=\"oiseau\">Pour Oiseau</option>
            </select>
        </div>
        <div class=\"stats-summary\">
            <span>Total: <strong>{{ nourritures|length }}</strong></span>
        </div>
    </div>

    <table class=\"data-table\" id=\"nourritureTable\">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Type Animal</th>
                <th>Prix (DT)</th>
                <th>Poids</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {% if nourritures|length > 0 %}
                {% for nourriture in nourritures %}
                <tr>
                    <td>#{{ nourriture.id }}</td>
                    <td>
                        {% if nourriture.image %}
                            <img src=\"{{ asset('image/Nourriture/' ~ nourriture.image) }}\" alt=\"{{ nourriture.nom }}\" class=\"table-image\">
                        {% else %}
                            <div class=\"no-image\">🍖</div>
                        {% endif %}
                    </td>
                    <td><strong>{{ nourriture.nom }}</strong></td>
                    <td><span class=\"badge badge-info\">{{ nourriture.typeAnimal }}</span></td>
                    <td><strong>{{ nourriture.prix|number_format(3, '.', ' ') }}</strong></td>
                    <td>{{ nourriture.poids|default('N/A') }}</td>
                    <td>
                        {% if nourriture.stock > 10 %}
                            <span class=\"badge badge-success\">{{ nourriture.stock }}</span>
                        {% elseif nourriture.stock > 0 %}
                            <span class=\"badge badge-warning\">{{ nourriture.stock }}</span>
                        {% else %}
                            <span class=\"badge badge-danger\">0</span>
                        {% endif %}
                    </td>
                    <td>
                        <div class=\"action-buttons\">
                            <button class=\"btn-icon btn-edit\" onclick=\"editItem({{ nourriture.id }})\" title=\"Modifier\">
                                <i class=\"fas fa-edit\"></i>
                            </button>
                            <button class=\"btn-icon btn-delete\" onclick=\"deleteItem({{ nourriture.id }}, '{{ nourriture.nom }}')\" title=\"Supprimer\">
                                <i class=\"fas fa-trash\"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                {% endfor %}
            {% else %}
                <tr>
                    <td colspan=\"8\" class=\"empty-state\">
                        <i class=\"fas fa-drumstick-bite\" style=\"font-size: 48px; color: #ccc;\"></i>
                        <p>Aucune nourriture trouvée</p>
                    </td>
                </tr>
            {% endif %}
        </tbody>
    </table>
</div>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .page-header h1 { font-size: 28px; color: #333; }
    .btn { padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; }
    .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4); }
    .data-card { background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; }
    .data-card-header { padding: 20px 25px; border-bottom: 2px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; }
    .search-filter { display: flex; gap: 15px; }
    .search-filter input, .search-filter select { padding: 10px 15px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; }
    .search-filter input { width: 300px; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead { background: #f8f9fa; }
    .data-table th { padding: 15px; text-align: left; font-size: 12px; font-weight: 600; color: #666; text-transform: uppercase; }
    .data-table td { padding: 15px; border-bottom: 1px solid #f0f0f0; }
    .data-table tr:hover { background: #f8f9fa; }
    .table-image { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
    .no-image { width: 60px; height: 60px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .badge-success { background: #d4edda; color: #155724; }
    .badge-warning { background: #fff3cd; color: #856404; }
    .badge-danger { background: #f8d7da; color: #721c24; }
    .badge-info { background: #d1ecf1; color: #0c5460; }
    .action-buttons { display: flex; gap: 8px; }
    .btn-icon { width: 35px; height: 35px; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
    .btn-edit { background: #e3f2fd; color: #1976d2; }
    .btn-edit:hover { background: #1976d2; color: white; }
    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
</style>

<script>
function openAddModal() {
    alert('Modal d\\'ajout à implémenter');
}

function editItem(id) {
    alert('Modification de la nourriture #' + id);
}

function deleteItem(id, nom) {
    if (confirm('Supprimer \"' + nom + '\" ?')) {
        alert('Suppression de #' + id);
    }
}

function filterTable() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const typeValue = document.getElementById('typeFilter').value.toLowerCase();
    const rows = document.getElementById('nourritureTable').getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const nom = rows[i].cells[2].textContent.toLowerCase();
        const type = rows[i].cells[3].textContent.toLowerCase();
        const matchSearch = nom.includes(searchValue);
        const matchType = typeValue === '' || type.includes(typeValue);
        rows[i].style.display = (matchSearch && matchType) ? '' : 'none';
    }
}
</script>
{% endblock %}", "admin/nourriture.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\admin\\nourriture.html.twig");
    }
}
