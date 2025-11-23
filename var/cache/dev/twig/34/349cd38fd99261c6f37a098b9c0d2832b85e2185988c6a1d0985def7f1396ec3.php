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

/* admin/dashboard.html.twig */
class __TwigTemplate_cadc0826db20cb8e72ff6a4a7ac716a528e5b051e102a44287c85eca668e174e extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'extra_styles' => [$this, 'block_extra_styles'],
            'admin_content' => [$this, 'block_admin_content'],
            'extra_scripts' => [$this, 'block_extra_scripts'],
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
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

        $this->parent = $this->loadTemplate("admin/base_admin.html.twig", "admin/dashboard.html.twig", 1);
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
    public function block_extra_styles($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_styles"));

        // line 6
        yield "<style>
    .datetime-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 25px;
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
    }

    .datetime-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .date-section h2 {
        font-size: 32px;
        margin-bottom: 5px;
    }

    .time-display {
        font-size: 48px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s;
        border-left: 4px solid #667eea;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .stat-number {
        font-size: 38px;
        font-weight: bold;
        color: #333;
        margin-bottom: 8px;
    }

    .stat-label {
        color: #666;
        font-size: 14px;
        font-weight: 500;
    }

    .chart-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }

    .chart-header {
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .chart-title {
        font-size: 20px;
        font-weight: bold;
        color: #333;
    }

    .fake-chart {
        height: 300px;
        background: linear-gradient(180deg, rgba(102, 126, 234, 0.1) 0%, rgba(102, 126, 234, 0.02) 100%);
        border-radius: 10px;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        padding: 20px;
        gap: 10px;
    }

    .chart-bar {
        flex: 1;
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        border-radius: 8px 8px 0 0;
        animation: growBar 1s ease-out;
    }

    @keyframes growBar {
        from { height: 0; }
    }

    .tunisia-map-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }

    .map-container {
        height: 400px;
        background: #f8f9fa;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .map-placeholder {
        text-align: center;
        color: #999;
    }

    .map-placeholder i {
        font-size: 80px;
        margin-bottom: 15px;
        color: #667eea;
    }

    .map-legend {
        display: flex;
        gap: 20px;
        margin-top: 20px;
        justify-content: center;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .legend-color {
        width: 20px;
        height: 20px;
        border-radius: 4px;
    }

    .calendar-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .calendar-month {
        font-size: 20px;
        font-weight: bold;
        color: #333;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
    }

    .calendar-day {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .calendar-day.header {
        color: #999;
        font-weight: 600;
        font-size: 12px;
    }

    .calendar-day.today {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .calendar-day:not(.header):not(.today):hover {
        background: #f0f0f0;
        cursor: pointer;
    }
</style>
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 231
    public function block_admin_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "admin_content"));

        // line 232
        yield "<!-- DATE ET HEURE -->
<div class=\"datetime-card\">
    <div class=\"datetime-content\">
        <div class=\"date-section\">
            <h2 id=\"currentDate\">Loading...</h2>
            <p id=\"currentDay\">Loading...</p>
        </div>
        <div class=\"time-section\">
            <div class=\"time-display\" id=\"currentTime\">00:00:00</div>
        </div>
    </div>
</div>

<!-- STATISTIQUES -->
<div class=\"stats-grid\">
    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">👥</div>
        </div>
        <div class=\"stat-number\">";
        // line 251
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 251, $this->source); })()), "total_users", [], "any", false, false, false, 251), "html", null, true);
        yield "</div>
        <div class=\"stat-label\">Total Utilisateurs</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">👑</div>
        </div>
        <div class=\"stat-number\">";
        // line 259
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 259, $this->source); })()), "total_admins", [], "any", false, false, false, 259), "html", null, true);
        yield "</div>
        <div class=\"stat-label\">Administrateurs</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">🐾</div>
        </div>
        <div class=\"stat-number\">";
        // line 267
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 267, $this->source); })()), "total_animals", [], "any", false, false, false, 267), "html", null, true);
        yield "</div>
        <div class=\"stat-label\">Animaux</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">🍖</div>
        </div>
        <div class=\"stat-number\">";
        // line 275
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 275, $this->source); })()), "total_nourriture", [], "any", false, false, false, 275), "html", null, true);
        yield "</div>
        <div class=\"stat-label\">Nourriture</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">🎾</div>
        </div>
        <div class=\"stat-number\">";
        // line 283
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 283, $this->source); })()), "total_accessoires", [], "any", false, false, false, 283), "html", null, true);
        yield "</div>
        <div class=\"stat-label\">Accessoires</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">📦</div>
        </div>
        <div class=\"stat-number\">";
        // line 291
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 291, $this->source); })()), "total_animals", [], "any", false, false, false, 291) + CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 291, $this->source); })()), "total_nourriture", [], "any", false, false, false, 291)) + CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 291, $this->source); })()), "total_accessoires", [], "any", false, false, false, 291)), "html", null, true);
        yield "</div>
        <div class=\"stat-label\">Total Produits</div>
    </div>
</div>

<!-- GRAPHIQUE ET CALENDRIER -->
<div style=\"display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;\">
    <div class=\"chart-card\">
        <div class=\"chart-header\">
            <h3 class=\"chart-title\">📊 Statistiques des Ventes</h3>
        </div>
        <div class=\"fake-chart\">
            <div class=\"chart-bar\" style=\"height: 80%;\"></div>
            <div class=\"chart-bar\" style=\"height: 60%;\"></div>
            <div class=\"chart-bar\" style=\"height: 90%;\"></div>
            <div class=\"chart-bar\" style=\"height: 70%;\"></div>
            <div class=\"chart-bar\" style=\"height: 85%;\"></div>
            <div class=\"chart-bar\" style=\"height: 75%;\"></div>
        </div>
    </div>

    <div class=\"calendar-card\">
        <div class=\"calendar-header\">
            <h3 class=\"calendar-month\" id=\"calendarMonth\">Loading...</h3>
        </div>
        <div class=\"calendar-grid\" id=\"calendarGrid\"></div>
    </div>
</div>

<!-- CARTE TUNISIE -->
<div class=\"tunisia-map-card\">
    <div class=\"chart-header\">
        <h3 class=\"chart-title\">🗺️ Répartition Géographique en Tunisie</h3>
    </div>
    <div class=\"map-container\">
        <div class=\"map-placeholder\">
            <i class=\"fas fa-map-marked-alt\"></i>
            <p>Carte interactive de la Tunisie</p>
            <p style=\"font-size: 14px; margin-top: 10px;\">Visualisation de la répartition des utilisateurs</p>
        </div>
    </div>
    <div class=\"map-legend\">
        <div class=\"legend-item\">
            <div class=\"legend-color\" style=\"background: #52c41a;\"></div>
            <span>Haute activité</span>
        </div>
        <div class=\"legend-item\">
            <div class=\"legend-color\" style=\"background: #faad14;\"></div>
            <span>Activité moyenne</span>
        </div>
        <div class=\"legend-item\">
            <div class=\"legend-color\" style=\"background: #ff4d4f;\"></div>
            <span>Faible activité</span>
        </div>
    </div>
</div>
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 349
    public function block_extra_scripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extra_scripts"));

        // line 350
        yield "<script>
    function updateDateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const dateStr = now.toLocaleDateString('fr-FR', options);
        document.getElementById('currentDate').textContent = dateStr.split(',')[1].trim();
        document.getElementById('currentDay').textContent = dateStr.split(',')[0];
        
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('currentTime').textContent = `\${hours}:\${minutes}:\${seconds}`;
    }

    function generateCalendar() {
        const now = new Date();
        const month = now.getMonth();
        const year = now.getFullYear();
        const today = now.getDate();
        
        const monthNames = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 
                           'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
        
        document.getElementById('calendarMonth').textContent = `\${monthNames[month]} \${year}`;
        
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        const grid = document.getElementById('calendarGrid');
        grid.innerHTML = '';
        
        const days = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
        days.forEach(day => {
            const div = document.createElement('div');
            div.className = 'calendar-day header';
            div.textContent = day;
            grid.appendChild(div);
        });
        
        for (let i = 0; i < firstDay; i++) {
            const div = document.createElement('div');
            div.className = 'calendar-day';
            grid.appendChild(div);
        }
        
        for (let day = 1; day <= daysInMonth; day++) {
            const div = document.createElement('div');
            div.className = 'calendar-day';
            if (day === today) div.classList.add('today');
            div.textContent = day;
            grid.appendChild(div);
        }
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);
    generateCalendar();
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
        return "admin/dashboard.html.twig";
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
        return array (  463 => 350,  456 => 349,  391 => 291,  380 => 283,  369 => 275,  358 => 267,  347 => 259,  336 => 251,  315 => 232,  308 => 231,  77 => 6,  70 => 5,  56 => 3,  39 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}

{% block title %}Dashboard Admin - HayawenTN{% endblock %}

{% block extra_styles %}
<style>
    .datetime-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 25px;
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
    }

    .datetime-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .date-section h2 {
        font-size: 32px;
        margin-bottom: 5px;
    }

    .time-display {
        font-size: 48px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s;
        border-left: 4px solid #667eea;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .stat-number {
        font-size: 38px;
        font-weight: bold;
        color: #333;
        margin-bottom: 8px;
    }

    .stat-label {
        color: #666;
        font-size: 14px;
        font-weight: 500;
    }

    .chart-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }

    .chart-header {
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .chart-title {
        font-size: 20px;
        font-weight: bold;
        color: #333;
    }

    .fake-chart {
        height: 300px;
        background: linear-gradient(180deg, rgba(102, 126, 234, 0.1) 0%, rgba(102, 126, 234, 0.02) 100%);
        border-radius: 10px;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        padding: 20px;
        gap: 10px;
    }

    .chart-bar {
        flex: 1;
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        border-radius: 8px 8px 0 0;
        animation: growBar 1s ease-out;
    }

    @keyframes growBar {
        from { height: 0; }
    }

    .tunisia-map-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }

    .map-container {
        height: 400px;
        background: #f8f9fa;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .map-placeholder {
        text-align: center;
        color: #999;
    }

    .map-placeholder i {
        font-size: 80px;
        margin-bottom: 15px;
        color: #667eea;
    }

    .map-legend {
        display: flex;
        gap: 20px;
        margin-top: 20px;
        justify-content: center;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .legend-color {
        width: 20px;
        height: 20px;
        border-radius: 4px;
    }

    .calendar-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .calendar-month {
        font-size: 20px;
        font-weight: bold;
        color: #333;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
    }

    .calendar-day {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .calendar-day.header {
        color: #999;
        font-weight: 600;
        font-size: 12px;
    }

    .calendar-day.today {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .calendar-day:not(.header):not(.today):hover {
        background: #f0f0f0;
        cursor: pointer;
    }
</style>
{% endblock %}

{% block admin_content %}
<!-- DATE ET HEURE -->
<div class=\"datetime-card\">
    <div class=\"datetime-content\">
        <div class=\"date-section\">
            <h2 id=\"currentDate\">Loading...</h2>
            <p id=\"currentDay\">Loading...</p>
        </div>
        <div class=\"time-section\">
            <div class=\"time-display\" id=\"currentTime\">00:00:00</div>
        </div>
    </div>
</div>

<!-- STATISTIQUES -->
<div class=\"stats-grid\">
    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">👥</div>
        </div>
        <div class=\"stat-number\">{{ stats.total_users }}</div>
        <div class=\"stat-label\">Total Utilisateurs</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">👑</div>
        </div>
        <div class=\"stat-number\">{{ stats.total_admins }}</div>
        <div class=\"stat-label\">Administrateurs</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">🐾</div>
        </div>
        <div class=\"stat-number\">{{ stats.total_animals }}</div>
        <div class=\"stat-label\">Animaux</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">🍖</div>
        </div>
        <div class=\"stat-number\">{{ stats.total_nourriture }}</div>
        <div class=\"stat-label\">Nourriture</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">🎾</div>
        </div>
        <div class=\"stat-number\">{{ stats.total_accessoires }}</div>
        <div class=\"stat-label\">Accessoires</div>
    </div>

    <div class=\"stat-card\">
        <div class=\"stat-header\">
            <div class=\"stat-icon\">📦</div>
        </div>
        <div class=\"stat-number\">{{ stats.total_animals + stats.total_nourriture + stats.total_accessoires }}</div>
        <div class=\"stat-label\">Total Produits</div>
    </div>
</div>

<!-- GRAPHIQUE ET CALENDRIER -->
<div style=\"display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;\">
    <div class=\"chart-card\">
        <div class=\"chart-header\">
            <h3 class=\"chart-title\">📊 Statistiques des Ventes</h3>
        </div>
        <div class=\"fake-chart\">
            <div class=\"chart-bar\" style=\"height: 80%;\"></div>
            <div class=\"chart-bar\" style=\"height: 60%;\"></div>
            <div class=\"chart-bar\" style=\"height: 90%;\"></div>
            <div class=\"chart-bar\" style=\"height: 70%;\"></div>
            <div class=\"chart-bar\" style=\"height: 85%;\"></div>
            <div class=\"chart-bar\" style=\"height: 75%;\"></div>
        </div>
    </div>

    <div class=\"calendar-card\">
        <div class=\"calendar-header\">
            <h3 class=\"calendar-month\" id=\"calendarMonth\">Loading...</h3>
        </div>
        <div class=\"calendar-grid\" id=\"calendarGrid\"></div>
    </div>
</div>

<!-- CARTE TUNISIE -->
<div class=\"tunisia-map-card\">
    <div class=\"chart-header\">
        <h3 class=\"chart-title\">🗺️ Répartition Géographique en Tunisie</h3>
    </div>
    <div class=\"map-container\">
        <div class=\"map-placeholder\">
            <i class=\"fas fa-map-marked-alt\"></i>
            <p>Carte interactive de la Tunisie</p>
            <p style=\"font-size: 14px; margin-top: 10px;\">Visualisation de la répartition des utilisateurs</p>
        </div>
    </div>
    <div class=\"map-legend\">
        <div class=\"legend-item\">
            <div class=\"legend-color\" style=\"background: #52c41a;\"></div>
            <span>Haute activité</span>
        </div>
        <div class=\"legend-item\">
            <div class=\"legend-color\" style=\"background: #faad14;\"></div>
            <span>Activité moyenne</span>
        </div>
        <div class=\"legend-item\">
            <div class=\"legend-color\" style=\"background: #ff4d4f;\"></div>
            <span>Faible activité</span>
        </div>
    </div>
</div>
{% endblock %}

{% block extra_scripts %}
<script>
    function updateDateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const dateStr = now.toLocaleDateString('fr-FR', options);
        document.getElementById('currentDate').textContent = dateStr.split(',')[1].trim();
        document.getElementById('currentDay').textContent = dateStr.split(',')[0];
        
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('currentTime').textContent = `\${hours}:\${minutes}:\${seconds}`;
    }

    function generateCalendar() {
        const now = new Date();
        const month = now.getMonth();
        const year = now.getFullYear();
        const today = now.getDate();
        
        const monthNames = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 
                           'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
        
        document.getElementById('calendarMonth').textContent = `\${monthNames[month]} \${year}`;
        
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        const grid = document.getElementById('calendarGrid');
        grid.innerHTML = '';
        
        const days = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
        days.forEach(day => {
            const div = document.createElement('div');
            div.className = 'calendar-day header';
            div.textContent = day;
            grid.appendChild(div);
        });
        
        for (let i = 0; i < firstDay; i++) {
            const div = document.createElement('div');
            div.className = 'calendar-day';
            grid.appendChild(div);
        }
        
        for (let day = 1; day <= daysInMonth; day++) {
            const div = document.createElement('div');
            div.className = 'calendar-day';
            if (day === today) div.classList.add('today');
            div.textContent = day;
            grid.appendChild(div);
        }
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);
    generateCalendar();
</script>
{% endblock %}", "admin/dashboard.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\admin\\dashboard.html.twig");
    }
}
