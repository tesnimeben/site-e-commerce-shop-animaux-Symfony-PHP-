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

/* admin/animaux.html.twig */
class __TwigTemplate_50ad3e550fe4f03c6e2951795cf482d732b026652f6e34524b8d18c74ae85ce1 extends Template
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
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/animaux.html.twig"));

        $this->parent = $this->loadTemplate("admin/base_admin.html.twig", "admin/animaux.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Gestion Animaux - Admin";
        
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
    <h1>🐾 Gestion des Animaux</h1>
    <button class=\"btn btn-primary\" onclick=\"openAddModal()\">
        <i class=\"fas fa-plus\"></i> Ajouter un animal
    </button>
</div>

<div class=\"data-card\">
    <div class=\"data-card-header\">
        <div class=\"search-filter\">
            <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher un animal...\" onkeyup=\"filterTable()\">
            <select id=\"typeFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les types</option>
                <option value=\"chien\">Chien</option>
                <option value=\"chat\">Chat</option>
                <option value=\"lapin\">Lapin</option>
                <option value=\"hamster\">Hamster</option>
                <option value=\"oiseau\">Oiseau</option>
            </select>
        </div>
        <div class=\"stats-summary\">
            <span>Total: <strong>";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["animaux"]) || array_key_exists("animaux", $context) ? $context["animaux"] : (function () { throw new RuntimeError('Variable "animaux" does not exist.', 27, $this->source); })())), "html", null, true);
        yield "</strong></span>
        </div>
    </div>

    <table class=\"data-table\" id=\"animalTable\">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Type</th>
                <th>Prix (DT)</th>
                <th>Stock</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            ";
        // line 45
        if ((1 === CoreExtension::compare(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["animaux"]) || array_key_exists("animaux", $context) ? $context["animaux"] : (function () { throw new RuntimeError('Variable "animaux" does not exist.', 45, $this->source); })())), 0))) {
            // line 46
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["animaux"]) || array_key_exists("animaux", $context) ? $context["animaux"] : (function () { throw new RuntimeError('Variable "animaux" does not exist.', 46, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["animal"]) {
                // line 47
                yield "                <tr>
                    <td>#";
                // line 48
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "id", [], "any", false, false, false, 48), "html", null, true);
                yield "</td>
                    <td>
                        ";
                // line 50
                if (CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "image", [], "any", false, false, false, 50)) {
                    // line 51
                    yield "                            <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("image/Animaux/" . CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "image", [], "any", false, false, false, 51))), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "nom", [], "any", false, false, false, 51), "html", null, true);
                    yield "\" class=\"table-image\">
                        ";
                } else {
                    // line 53
                    yield "                            <div class=\"no-image\">🐾</div>
                        ";
                }
                // line 55
                yield "                    </td>
                    <td><strong>";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "nom", [], "any", false, false, false, 56), "html", null, true);
                yield "</strong></td>
                    <td><span class=\"badge badge-info\">";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "type", [], "any", false, false, false, 57), "html", null, true);
                yield "</span></td>
                    <td><strong>";
                // line 58
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "prix", [], "any", false, false, false, 58), 3, ".", " "), "html", null, true);
                yield "</strong></td>
                    <td>
                        ";
                // line 60
                if ((1 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "stock", [], "any", false, false, false, 60), 10))) {
                    // line 61
                    yield "                            <span class=\"badge badge-success\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "stock", [], "any", false, false, false, 61), "html", null, true);
                    yield "</span>
                        ";
                } elseif ((1 === CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source,                 // line 62
$context["animal"], "stock", [], "any", false, false, false, 62), 0))) {
                    // line 63
                    yield "                            <span class=\"badge badge-warning\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "stock", [], "any", false, false, false, 63), "html", null, true);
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
                        <div class=\"description-cell\">
                            ";
                // line 70
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), ((CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "description", [], "any", true, true, false, 70)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "description", [], "any", false, false, false, 70), "Aucune description")) : ("Aucune description")), 0, 50), "html", null, true);
                yield "...
                        </div>
                    </td>
                    <td>
                        <div class=\"action-buttons\">
                            <button class=\"btn-icon btn-edit\" onclick=\"editAnimal(";
                // line 75
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "id", [], "any", false, false, false, 75), "html", null, true);
                yield ")\" title=\"Modifier\">
                                <i class=\"fas fa-edit\"></i>
                            </button>
                            <button class=\"btn-icon btn-delete\" onclick=\"deleteAnimal(";
                // line 78
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "id", [], "any", false, false, false, 78), "html", null, true);
                yield ", '";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["animal"], "nom", [], "any", false, false, false, 78), "html", null, true);
                yield "')\" title=\"Supprimer\">
                                <i class=\"fas fa-trash\"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['animal'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 85
            yield "            ";
        } else {
            // line 86
            yield "                <tr>
                    <td colspan=\"8\" class=\"empty-state\">
                        <i class=\"fas fa-paw\" style=\"font-size: 48px; color: #ccc;\"></i>
                        <p>Aucun animal trouvé</p>
                    </td>
                </tr>
            ";
        }
        // line 93
        yield "        </tbody>
    </table>
</div>

<!-- Modal Ajout/Modification -->
<div id=\"animalModal\" class=\"modal\">
    <div class=\"modal-content\">
        <div class=\"modal-header\">
            <h2 id=\"modalTitle\">Ajouter un animal</h2>
            <button class=\"modal-close\" onclick=\"closeModal()\">&times;</button>
        </div>
        <form id=\"animalForm\" method=\"POST\">
            <div class=\"form-grid\">
                <div class=\"form-group\">
                    <label>Nom de l'animal *</label>
                    <input type=\"text\" name=\"nom\" required placeholder=\"Ex: Golden Retriever\">
                </div>

                <div class=\"form-group\">
                    <label>Type *</label>
                    <select name=\"type\" required>
                        <option value=\"\">Choisir...</option>
                        <option value=\"chien\">Chien</option>
                        <option value=\"chat\">Chat</option>
                        <option value=\"lapin\">Lapin</option>
                        <option value=\"hamster\">Hamster</option>
                        <option value=\"oiseau\">Oiseau</option>
                    </select>
                </div>

                <div class=\"form-group\">
                    <label>Prix (DT) *</label>
                    <input type=\"number\" step=\"0.001\" name=\"prix\" required placeholder=\"0.000\">
                </div>

                <div class=\"form-group\">
                    <label>Stock *</label>
                    <input type=\"number\" name=\"stock\" required placeholder=\"0\">
                </div>

                <div class=\"form-group full-width\">
                    <label>Image</label>
                    <input type=\"file\" name=\"image\" placeholder=\"nom_image.jpg (doit être dans public/image/Animaux/)\">
                </div>

                <div class=\"form-group full-width\">
                    <label>Description</label>
                    <textarea name=\"description\" rows=\"4\" placeholder=\"Description de l'animal...\"></textarea>
                </div>
            </div>

            <div class=\"modal-footer\">
                <button type=\"button\" class=\"btn btn-secondary\" onclick=\"closeModal()\">Annuler</button>
                <button type=\"submit\" class=\"btn btn-primary\">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    font-size: 28px;
    color: #333;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
}

.btn-secondary {
    background: #e0e0e0;
    color: #333;
}

.data-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
}

.data-card-header {
    padding: 20px 25px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.search-filter {
    display: flex;
    gap: 15px;
}

.search-filter input,
.search-filter select {
    padding: 10px 15px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
}

.search-filter input {
    width: 300px;
}

.stats-summary {
    font-size: 14px;
    color: #666;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table thead {
    background: #f8f9fa;
}

.data-table th {
    padding: 15px;
    text-align: left;
    font-size: 12px;
    font-weight: 600;
    color: #666;
    text-transform: uppercase;
}

.data-table td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.data-table tr:hover {
    background: #f8f9fa;
}

.table-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.no-image {
    width: 60px;
    height: 60px;
    background: #f0f0f0;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-success {
    background: #d4edda;
    color: #155724;
}

.badge-warning {
    background: #fff3cd;
    color: #856404;
}

.badge-danger {
    background: #f8d7da;
    color: #721c24;
}

.badge-info {
    background: #d1ecf1;
    color: #0c5460;
}

.description-cell {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-icon {
    width: 35px;
    height: 35px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-edit {
    background: #e3f2fd;
    color: #1976d2;
}

.btn-edit:hover {
    background: #1976d2;
    color: white;
}

.btn-delete {
    background: #ffebee;
    color: #c62828;
}

.btn-delete:hover {
    background: #c62828;
    color: white;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 2000;
    align-items: center;
    justify-content: center;
}

.modal.active {
    display: flex;
}

.modal-content {
    background: white;
    border-radius: 15px;
    width: 90%;
    max-width: 700px;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    padding: 25px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    font-size: 24px;
    color: #333;
}

.modal-close {
    width: 40px;
    height: 40px;
    border: none;
    background: #f0f0f0;
    border-radius: 50%;
    font-size: 24px;
    cursor: pointer;
    transition: all 0.3s;
}

.modal-close:hover {
    background: #e0e0e0;
    transform: rotate(90deg);
}

.form-grid {
    padding: 25px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 12px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
}

.modal-footer {
    padding: 20px 25px;
    border-top: 2px solid #f0f0f0;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
}
</style>

<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Ajouter un animal';
    document.getElementById('animalForm').reset();
    document.getElementById('animalModal').classList.add('active');
}

function closeModal() {
    document.getElementById('animalModal').classList.remove('active');
}

function editAnimal(id) {
    alert('Fonction de modification pour l\\'animal #' + id + '\\nÀ implémenter avec AJAX');
}

function deleteAnimal(id, nom) {
    if (confirm('Voulez-vous vraiment supprimer \"' + nom + '\" ?')) {
        alert('Suppression de l\\'animal #' + id + '\\nÀ implémenter avec AJAX');
    }
}

function filterTable() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const typeValue = document.getElementById('typeFilter').value.toLowerCase();
    const table = document.getElementById('animalTable');
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const nom = row.cells[2].textContent.toLowerCase();
        const type = row.cells[3].textContent.toLowerCase();

        const matchSearch = nom.includes(searchValue);
        const matchType = typeValue === '' || type.includes(typeValue);

        row.style.display = (matchSearch && matchType) ? '' : 'none';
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
        return "admin/animaux.html.twig";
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
        return array (  229 => 93,  220 => 86,  217 => 85,  202 => 78,  196 => 75,  188 => 70,  183 => 67,  179 => 65,  173 => 63,  171 => 62,  166 => 61,  164 => 60,  159 => 58,  155 => 57,  151 => 56,  148 => 55,  144 => 53,  136 => 51,  134 => 50,  129 => 48,  126 => 47,  121 => 46,  119 => 45,  98 => 27,  75 => 6,  68 => 5,  54 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Gestion Animaux - Admin{% endblock %}

{% block admin_content %}
<div class=\"page-header\">
    <h1>🐾 Gestion des Animaux</h1>
    <button class=\"btn btn-primary\" onclick=\"openAddModal()\">
        <i class=\"fas fa-plus\"></i> Ajouter un animal
    </button>
</div>

<div class=\"data-card\">
    <div class=\"data-card-header\">
        <div class=\"search-filter\">
            <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher un animal...\" onkeyup=\"filterTable()\">
            <select id=\"typeFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les types</option>
                <option value=\"chien\">Chien</option>
                <option value=\"chat\">Chat</option>
                <option value=\"lapin\">Lapin</option>
                <option value=\"hamster\">Hamster</option>
                <option value=\"oiseau\">Oiseau</option>
            </select>
        </div>
        <div class=\"stats-summary\">
            <span>Total: <strong>{{ animaux|length }}</strong></span>
        </div>
    </div>

    <table class=\"data-table\" id=\"animalTable\">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Type</th>
                <th>Prix (DT)</th>
                <th>Stock</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {% if animaux|length > 0 %}
                {% for animal in animaux %}
                <tr>
                    <td>#{{ animal.id }}</td>
                    <td>
                        {% if animal.image %}
                            <img src=\"{{ asset('image/Animaux/' ~ animal.image) }}\" alt=\"{{ animal.nom }}\" class=\"table-image\">
                        {% else %}
                            <div class=\"no-image\">🐾</div>
                        {% endif %}
                    </td>
                    <td><strong>{{ animal.nom }}</strong></td>
                    <td><span class=\"badge badge-info\">{{ animal.type }}</span></td>
                    <td><strong>{{ animal.prix|number_format(3, '.', ' ') }}</strong></td>
                    <td>
                        {% if animal.stock > 10 %}
                            <span class=\"badge badge-success\">{{ animal.stock }}</span>
                        {% elseif animal.stock > 0 %}
                            <span class=\"badge badge-warning\">{{ animal.stock }}</span>
                        {% else %}
                            <span class=\"badge badge-danger\">0</span>
                        {% endif %}
                    </td>
                    <td>
                        <div class=\"description-cell\">
                            {{ animal.description|default('Aucune description')|slice(0, 50) }}...
                        </div>
                    </td>
                    <td>
                        <div class=\"action-buttons\">
                            <button class=\"btn-icon btn-edit\" onclick=\"editAnimal({{ animal.id }})\" title=\"Modifier\">
                                <i class=\"fas fa-edit\"></i>
                            </button>
                            <button class=\"btn-icon btn-delete\" onclick=\"deleteAnimal({{ animal.id }}, '{{ animal.nom }}')\" title=\"Supprimer\">
                                <i class=\"fas fa-trash\"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                {% endfor %}
            {% else %}
                <tr>
                    <td colspan=\"8\" class=\"empty-state\">
                        <i class=\"fas fa-paw\" style=\"font-size: 48px; color: #ccc;\"></i>
                        <p>Aucun animal trouvé</p>
                    </td>
                </tr>
            {% endif %}
        </tbody>
    </table>
</div>

<!-- Modal Ajout/Modification -->
<div id=\"animalModal\" class=\"modal\">
    <div class=\"modal-content\">
        <div class=\"modal-header\">
            <h2 id=\"modalTitle\">Ajouter un animal</h2>
            <button class=\"modal-close\" onclick=\"closeModal()\">&times;</button>
        </div>
        <form id=\"animalForm\" method=\"POST\">
            <div class=\"form-grid\">
                <div class=\"form-group\">
                    <label>Nom de l'animal *</label>
                    <input type=\"text\" name=\"nom\" required placeholder=\"Ex: Golden Retriever\">
                </div>

                <div class=\"form-group\">
                    <label>Type *</label>
                    <select name=\"type\" required>
                        <option value=\"\">Choisir...</option>
                        <option value=\"chien\">Chien</option>
                        <option value=\"chat\">Chat</option>
                        <option value=\"lapin\">Lapin</option>
                        <option value=\"hamster\">Hamster</option>
                        <option value=\"oiseau\">Oiseau</option>
                    </select>
                </div>

                <div class=\"form-group\">
                    <label>Prix (DT) *</label>
                    <input type=\"number\" step=\"0.001\" name=\"prix\" required placeholder=\"0.000\">
                </div>

                <div class=\"form-group\">
                    <label>Stock *</label>
                    <input type=\"number\" name=\"stock\" required placeholder=\"0\">
                </div>

                <div class=\"form-group full-width\">
                    <label>Image</label>
                    <input type=\"file\" name=\"image\" placeholder=\"nom_image.jpg (doit être dans public/image/Animaux/)\">
                </div>

                <div class=\"form-group full-width\">
                    <label>Description</label>
                    <textarea name=\"description\" rows=\"4\" placeholder=\"Description de l'animal...\"></textarea>
                </div>
            </div>

            <div class=\"modal-footer\">
                <button type=\"button\" class=\"btn btn-secondary\" onclick=\"closeModal()\">Annuler</button>
                <button type=\"submit\" class=\"btn btn-primary\">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    font-size: 28px;
    color: #333;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
}

.btn-secondary {
    background: #e0e0e0;
    color: #333;
}

.data-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
}

.data-card-header {
    padding: 20px 25px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.search-filter {
    display: flex;
    gap: 15px;
}

.search-filter input,
.search-filter select {
    padding: 10px 15px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
}

.search-filter input {
    width: 300px;
}

.stats-summary {
    font-size: 14px;
    color: #666;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table thead {
    background: #f8f9fa;
}

.data-table th {
    padding: 15px;
    text-align: left;
    font-size: 12px;
    font-weight: 600;
    color: #666;
    text-transform: uppercase;
}

.data-table td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.data-table tr:hover {
    background: #f8f9fa;
}

.table-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.no-image {
    width: 60px;
    height: 60px;
    background: #f0f0f0;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-success {
    background: #d4edda;
    color: #155724;
}

.badge-warning {
    background: #fff3cd;
    color: #856404;
}

.badge-danger {
    background: #f8d7da;
    color: #721c24;
}

.badge-info {
    background: #d1ecf1;
    color: #0c5460;
}

.description-cell {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-icon {
    width: 35px;
    height: 35px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-edit {
    background: #e3f2fd;
    color: #1976d2;
}

.btn-edit:hover {
    background: #1976d2;
    color: white;
}

.btn-delete {
    background: #ffebee;
    color: #c62828;
}

.btn-delete:hover {
    background: #c62828;
    color: white;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 2000;
    align-items: center;
    justify-content: center;
}

.modal.active {
    display: flex;
}

.modal-content {
    background: white;
    border-radius: 15px;
    width: 90%;
    max-width: 700px;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    padding: 25px;
    border-bottom: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    font-size: 24px;
    color: #333;
}

.modal-close {
    width: 40px;
    height: 40px;
    border: none;
    background: #f0f0f0;
    border-radius: 50%;
    font-size: 24px;
    cursor: pointer;
    transition: all 0.3s;
}

.modal-close:hover {
    background: #e0e0e0;
    transform: rotate(90deg);
}

.form-grid {
    padding: 25px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 12px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
}

.modal-footer {
    padding: 20px 25px;
    border-top: 2px solid #f0f0f0;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
}
</style>

<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Ajouter un animal';
    document.getElementById('animalForm').reset();
    document.getElementById('animalModal').classList.add('active');
}

function closeModal() {
    document.getElementById('animalModal').classList.remove('active');
}

function editAnimal(id) {
    alert('Fonction de modification pour l\\'animal #' + id + '\\nÀ implémenter avec AJAX');
}

function deleteAnimal(id, nom) {
    if (confirm('Voulez-vous vraiment supprimer \"' + nom + '\" ?')) {
        alert('Suppression de l\\'animal #' + id + '\\nÀ implémenter avec AJAX');
    }
}

function filterTable() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const typeValue = document.getElementById('typeFilter').value.toLowerCase();
    const table = document.getElementById('animalTable');
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const nom = row.cells[2].textContent.toLowerCase();
        const type = row.cells[3].textContent.toLowerCase();

        const matchSearch = nom.includes(searchValue);
        const matchType = typeValue === '' || type.includes(typeValue);

        row.style.display = (matchSearch && matchType) ? '' : 'none';
    }
}
</script>
{% endblock %}", "admin/animaux.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\admin\\animaux.html.twig");
    }
}
