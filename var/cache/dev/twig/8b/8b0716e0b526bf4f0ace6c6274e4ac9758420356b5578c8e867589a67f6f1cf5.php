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

/* admin/users.html.twig */
class __TwigTemplate_72bf45d0766b2b2fdd836a5145249c297b14154b15f3b139faca3381ce21bfe6 extends Template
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
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/users.html.twig"));

        $this->parent = $this->loadTemplate("admin/base_admin.html.twig", "admin/users.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Gestion Utilisateurs - Admin";
        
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
    <h1>👥 Gestion des Utilisateurs</h1>
</div>

<div class=\"data-card\">
    <div class=\"data-card-header\">
        <div class=\"search-filter\">
            <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher un utilisateur...\" onkeyup=\"filterTable()\">
            <select id=\"roleFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les rôles</option>
                <option value=\"admin\">Administrateurs</option>
                <option value=\"user\">Utilisateurs</option>
            </select>
        </div>
        <div class=\"stats-summary\">
            <span>Total: <strong>";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 21, $this->source); })())), "html", null, true);
        yield "</strong></span>
        </div>
    </div>

    <table class=\"data-table\" id=\"userTable\">
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            ";
        // line 38
        if ((1 === CoreExtension::compare(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 38, $this->source); })())), 0))) {
            // line 39
            yield "                ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 39, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["user"]) {
                // line 40
                yield "                <tr>
                    <td>#";
                // line 41
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 41), "html", null, true);
                yield "</td>
                    <td>
                        <div class=\"user-cell\">
                            <div class=\"user-avatar\">
                                ";
                // line 45
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["user"], "prenom", [], "any", false, false, false, 45)), "html", null, true);
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["user"], "nom", [], "any", false, false, false, 45)), "html", null, true);
                yield "
                            </div>
                            <div class=\"user-info\">
                                <strong>";
                // line 48
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "prenom", [], "any", false, false, false, 48), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "nom", [], "any", false, false, false, 48), "html", null, true);
                yield "</strong>
                            </div>
                        </div>
                    </td>
                    <td>";
                // line 52
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "email", [], "any", false, false, false, 52), "html", null, true);
                yield "</td>
                    <td>";
                // line 53
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["user"], "telephone", [], "any", true, true, false, 53)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "telephone", [], "any", false, false, false, 53), "N/A")) : ("N/A")), "html", null, true);
                yield "</td>
                    <td>";
                // line 54
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), ((CoreExtension::getAttribute($this->env, $this->source, $context["user"], "adresse", [], "any", true, true, false, 54)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "adresse", [], "any", false, false, false, 54), "N/A")) : ("N/A")), 0, 30), "html", null, true);
                yield "...</td>
                    <td>
                        ";
                // line 56
                if (CoreExtension::inFilter("ROLE_ADMIN", CoreExtension::getAttribute($this->env, $this->source, $context["user"], "roles", [], "any", false, false, false, 56))) {
                    // line 57
                    yield "                            <span class=\"badge badge-admin\">Admin</span>
                        ";
                } else {
                    // line 59
                    yield "                            <span class=\"badge badge-user\">User</span>
                        ";
                }
                // line 61
                yield "                    </td>
                    <td>
                        <div class=\"action-buttons\">
                            ";
                // line 64
                if ((0 !== CoreExtension::compare(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 64, $this->source); })()), "user", [], "any", false, false, false, 64), "id", [], "any", false, false, false, 64), CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 64)))) {
                    // line 65
                    yield "                                <button class=\"btn-icon btn-role\" onclick=\"changeRole(";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 65), "html", null, true);
                    yield ", '";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "prenom", [], "any", false, false, false, 65), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "nom", [], "any", false, false, false, 65), "html", null, true);
                    yield "', ";
                    yield ((CoreExtension::inFilter("ROLE_ADMIN", CoreExtension::getAttribute($this->env, $this->source, $context["user"], "roles", [], "any", false, false, false, 65))) ? ("true") : ("false"));
                    yield ")\" title=\"Changer le rôle\">
                                    <i class=\"fas fa-user-shield\"></i>
                                </button>
                                <button class=\"btn-icon btn-delete\" onclick=\"deleteUser(";
                    // line 68
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 68), "html", null, true);
                    yield ", '";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "prenom", [], "any", false, false, false, 68), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "nom", [], "any", false, false, false, 68), "html", null, true);
                    yield "')\" title=\"Supprimer\">
                                    <i class=\"fas fa-trash\"></i>
                                </button>
                            ";
                } else {
                    // line 72
                    yield "                                <span class=\"badge badge-info\">Vous</span>
                            ";
                }
                // line 74
                yield "                        </div>
                    </td>
                </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['user'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 78
            yield "            ";
        } else {
            // line 79
            yield "                <tr>
                    <td colspan=\"7\" class=\"empty-state\">
                        <i class=\"fas fa-users\" style=\"font-size: 48px; color: #ccc;\"></i>
                        <p>Aucun utilisateur trouvé</p>
                    </td>
                </tr>
            ";
        }
        // line 86
        yield "        </tbody>
    </table>
</div>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .page-header h1 { font-size: 28px; color: #333; }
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
    
    .user-cell { display: flex; align-items: center; gap: 12px; }
    .user-avatar { width: 45px; height: 45px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px; }
    
    .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .badge-admin { background: #f8d7da; color: #721c24; }
    .badge-user { background: #d4edda; color: #155724; }
    .badge-info { background: #d1ecf1; color: #0c5460; }
    
    .action-buttons { display: flex; gap: 8px; }
    .btn-icon { width: 35px; height: 35px; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
    .btn-role { background: #fff3cd; color: #856404; }
    .btn-role:hover { background: #856404; color: white; }
    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
</style>

<script>
function changeRole(id, nom, isAdmin) {
    const newRole = isAdmin ? 'USER' : 'ADMIN';
    const message = isAdmin 
        ? `Retirer les droits admin de \"\${nom}\" ?` 
        : `Promouvoir \"\${nom}\" en administrateur ?`;
    
    if (confirm(message)) {
        alert(`Changement de rôle pour #\${id} en \${newRole}\\nÀ implémenter avec AJAX`);
    }
}

function deleteUser(id, nom) {
    if (confirm(`Supprimer définitivement l'utilisateur \"\${nom}\" ?\\nCette action est irréversible !`)) {
        alert(`Suppression de l'utilisateur #\${id}\\nÀ implémenter avec AJAX`);
    }
}

function filterTable() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const roleValue = document.getElementById('roleFilter').value.toLowerCase();
    const rows = document.getElementById('userTable').getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const nom = rows[i].cells[1].textContent.toLowerCase();
        const email = rows[i].cells[2].textContent.toLowerCase();
        const role = rows[i].cells[5].textContent.toLowerCase();
        
        const matchSearch = nom.includes(searchValue) || email.includes(searchValue);
        const matchRole = roleValue === '' || role.includes(roleValue);
        
        rows[i].style.display = (matchSearch && matchRole) ? '' : 'none';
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
        return "admin/users.html.twig";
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
        return array (  224 => 86,  215 => 79,  212 => 78,  203 => 74,  199 => 72,  188 => 68,  175 => 65,  173 => 64,  168 => 61,  164 => 59,  160 => 57,  158 => 56,  153 => 54,  149 => 53,  145 => 52,  136 => 48,  129 => 45,  122 => 41,  119 => 40,  114 => 39,  112 => 38,  92 => 21,  75 => 6,  68 => 5,  54 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Gestion Utilisateurs - Admin{% endblock %}

{% block admin_content %}
<div class=\"page-header\">
    <h1>👥 Gestion des Utilisateurs</h1>
</div>

<div class=\"data-card\">
    <div class=\"data-card-header\">
        <div class=\"search-filter\">
            <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher un utilisateur...\" onkeyup=\"filterTable()\">
            <select id=\"roleFilter\" onchange=\"filterTable()\">
                <option value=\"\">Tous les rôles</option>
                <option value=\"admin\">Administrateurs</option>
                <option value=\"user\">Utilisateurs</option>
            </select>
        </div>
        <div class=\"stats-summary\">
            <span>Total: <strong>{{ users|length }}</strong></span>
        </div>
    </div>

    <table class=\"data-table\" id=\"userTable\">
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {% if users|length > 0 %}
                {% for user in users %}
                <tr>
                    <td>#{{ user.id }}</td>
                    <td>
                        <div class=\"user-cell\">
                            <div class=\"user-avatar\">
                                {{ user.prenom|first }}{{ user.nom|first }}
                            </div>
                            <div class=\"user-info\">
                                <strong>{{ user.prenom }} {{ user.nom }}</strong>
                            </div>
                        </div>
                    </td>
                    <td>{{ user.email }}</td>
                    <td>{{ user.telephone|default('N/A') }}</td>
                    <td>{{ user.adresse|default('N/A')|slice(0, 30) }}...</td>
                    <td>
                        {% if 'ROLE_ADMIN' in user.roles %}
                            <span class=\"badge badge-admin\">Admin</span>
                        {% else %}
                            <span class=\"badge badge-user\">User</span>
                        {% endif %}
                    </td>
                    <td>
                        <div class=\"action-buttons\">
                            {% if app.user.id != user.id %}
                                <button class=\"btn-icon btn-role\" onclick=\"changeRole({{ user.id }}, '{{ user.prenom }} {{ user.nom }}', {{ 'ROLE_ADMIN' in user.roles ? 'true' : 'false' }})\" title=\"Changer le rôle\">
                                    <i class=\"fas fa-user-shield\"></i>
                                </button>
                                <button class=\"btn-icon btn-delete\" onclick=\"deleteUser({{ user.id }}, '{{ user.prenom }} {{ user.nom }}')\" title=\"Supprimer\">
                                    <i class=\"fas fa-trash\"></i>
                                </button>
                            {% else %}
                                <span class=\"badge badge-info\">Vous</span>
                            {% endif %}
                        </div>
                    </td>
                </tr>
                {% endfor %}
            {% else %}
                <tr>
                    <td colspan=\"7\" class=\"empty-state\">
                        <i class=\"fas fa-users\" style=\"font-size: 48px; color: #ccc;\"></i>
                        <p>Aucun utilisateur trouvé</p>
                    </td>
                </tr>
            {% endif %}
        </tbody>
    </table>
</div>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .page-header h1 { font-size: 28px; color: #333; }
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
    
    .user-cell { display: flex; align-items: center; gap: 12px; }
    .user-avatar { width: 45px; height: 45px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px; }
    
    .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .badge-admin { background: #f8d7da; color: #721c24; }
    .badge-user { background: #d4edda; color: #155724; }
    .badge-info { background: #d1ecf1; color: #0c5460; }
    
    .action-buttons { display: flex; gap: 8px; }
    .btn-icon { width: 35px; height: 35px; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
    .btn-role { background: #fff3cd; color: #856404; }
    .btn-role:hover { background: #856404; color: white; }
    .btn-delete { background: #ffebee; color: #c62828; }
    .btn-delete:hover { background: #c62828; color: white; }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
</style>

<script>
function changeRole(id, nom, isAdmin) {
    const newRole = isAdmin ? 'USER' : 'ADMIN';
    const message = isAdmin 
        ? `Retirer les droits admin de \"\${nom}\" ?` 
        : `Promouvoir \"\${nom}\" en administrateur ?`;
    
    if (confirm(message)) {
        alert(`Changement de rôle pour #\${id} en \${newRole}\\nÀ implémenter avec AJAX`);
    }
}

function deleteUser(id, nom) {
    if (confirm(`Supprimer définitivement l'utilisateur \"\${nom}\" ?\\nCette action est irréversible !`)) {
        alert(`Suppression de l'utilisateur #\${id}\\nÀ implémenter avec AJAX`);
    }
}

function filterTable() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const roleValue = document.getElementById('roleFilter').value.toLowerCase();
    const rows = document.getElementById('userTable').getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const nom = rows[i].cells[1].textContent.toLowerCase();
        const email = rows[i].cells[2].textContent.toLowerCase();
        const role = rows[i].cells[5].textContent.toLowerCase();
        
        const matchSearch = nom.includes(searchValue) || email.includes(searchValue);
        const matchRole = roleValue === '' || role.includes(roleValue);
        
        rows[i].style.display = (matchSearch && matchRole) ? '' : 'none';
    }
}
</script>
{% endblock %}", "admin/users.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\admin\\users.html.twig");
    }
}
