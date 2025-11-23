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

/* annonce/ajouter.html.twig */
class __TwigTemplate_f4bb830bf2f189b52a5054a3bbdb4637f0581bbe8a3b837b585838f23751eab4 extends Template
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
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "annonce/ajouter.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "annonce/ajouter.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Ajouter une Annonce - HayawenTN";
        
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
    .annonce-container {
        max-width: 900px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-header h1 {
        font-size: 32px;
        color: #1F734F;
        margin-bottom: 10px;
    }

    .page-header p {
        color: #666;
        font-size: 16px;
    }

    .type-selector {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }

    .type-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        border: 3px solid transparent;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .type-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(31, 115, 79, 0.2);
    }

    .type-card.active {
        border-color: #1F734F;
        background: #f0fff4;
    }

    .type-icon {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .type-card h3 {
        font-size: 20px;
        color: #333;
        margin: 0;
    }

    .form-card {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        display: none;
    }

    .form-card.active {
        display: block;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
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

    .form-group label span {
        color: #ff4757;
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
        border-color: #1F734F;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-top: 30px;
    }

    .btn {
        padding: 14px 30px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 16px;
    }

    .btn-primary {
        background: #1F734F;
        color: white;
        flex: 1;
    }

    .btn-primary:hover {
        background: #1a5f42;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(31, 115, 79, 0.3);
    }

    .btn-secondary {
        background: #e0e0e0;
        color: #333;
    }

    .btn-secondary:hover {
        background: #d0d0d0;
    }

    .info-box {
        background: #e8f5e9;
        border-left: 4px solid #4caf50;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .info-box p {
        margin: 0;
        color: #2e7d32;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .type-selector {
            grid-template-columns: 1fr;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
";
        
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->leave($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof);

        return; yield '';
    }

    // line 189
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02 = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02->enter($__internal_319393461309892924ff6e74d6d6e64287df64b63545b994e100d4ab223aed02_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 190
        yield "<div class=\"annonce-container\">
    <div class=\"page-header\">
        <h1>📢 Publier une Annonce</h1>
        <p>Partagez vos produits avec la communauté HayawenTN</p>
    </div>

    <div class=\"info-box\">
        <p>ℹ️ Votre annonce sera examinée par notre équipe avant d'être publiée sur le site.</p>
    </div>

    <!-- Sélection du type -->
    <div class=\"type-selector\">
        <div class=\"type-card\" onclick=\"selectType('animal')\">
            <div class=\"type-icon\">🐾</div>
            <h3>Animal</h3>
        </div>
        <div class=\"type-card\" onclick=\"selectType('nourriture')\">
            <div class=\"type-icon\">🍖</div>
            <h3>Nourriture</h3>
        </div>
        <div class=\"type-card\" onclick=\"selectType('accessoire')\">
            <div class=\"type-icon\">🎾</div>
            <h3>Accessoire</h3>
        </div>
    </div>

    <!-- Formulaire Animal -->
    <form id=\"form-animal\" class=\"form-card\" method=\"POST\" action=\"";
        // line 217
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_annonce_creer");
        yield "\">
        <h2>🐾 Annonce Animal</h2>
        <input type=\"hidden\" name=\"type\" value=\"animal\">
        
        <div class=\"form-grid\">
            <div class=\"form-group\">
                <label>Nom de l'animal <span>*</span></label>
                <input type=\"text\" name=\"titre\" required placeholder=\"Ex: Golden Retriever\">
            </div>

            <div class=\"form-group\">
                <label>Type <span>*</span></label>
                <select name=\"categorie\" required>
                    <option value=\"\">Choisir...</option>
                    <option value=\"chien\">Chien</option>
                    <option value=\"chat\">Chat</option>
                    <option value=\"lapin\">Lapin</option>
                    <option value=\"hamster\">Hamster</option>
                    <option value=\"oiseau\">Oiseau</option>
                </select>
            </div>

            <div class=\"form-group\">
                <label>Prix (DT) <span>*</span></label>
                <input type=\"number\" step=\"0.001\" name=\"prix\" required placeholder=\"0.000\">
            </div>

            <div class=\"form-group\">
                <label>Stock <span>*</span></label>
                <input type=\"number\" name=\"stock\" required placeholder=\"0\">
            </div>

            <div class=\"form-group full-width\">
                <label>Nom de l'image</label>
                <input type=\"file\" name=\"image\" placeholder=\"mon-animal.jpg (dans public/image/Animaux/)\">
            </div>

            <div class=\"form-group full-width\">
                <label>Description</label>
                <textarea name=\"description\" rows=\"4\" placeholder=\"Décrivez votre animal...\"></textarea>
            </div>
        </div>

        <div class=\"form-actions\">
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"resetForm()\">Annuler</button>
            <button type=\"submit\" class=\"btn btn-primary\">📤 Soumettre l'annonce</button>
        </div>
    </form>

    <!-- Formulaire Nourriture -->
    <form id=\"form-nourriture\" class=\"form-card\" method=\"POST\" action=\"";
        // line 267
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_annonce_creer");
        yield "\">
        <h2>🍖 Annonce Nourriture</h2>
        <input type=\"hidden\" name=\"type\" value=\"nourriture\">
        
        <div class=\"form-grid\">
            <div class=\"form-group\">
                <label>Nom du produit <span>*</span></label>
                <input type=\"text\" name=\"titre\" required placeholder=\"Ex: Croquettes Premium\">
            </div>

            <div class=\"form-group\">
                <label>Pour quel animal <span>*</span></label>
                <select name=\"categorie\" required>
                    <option value=\"\">Choisir...</option>
                    <option value=\"chien\">Chien</option>
                    <option value=\"chat\">Chat</option>
                    <option value=\"lapin\">Lapin</option>
                    <option value=\"oiseau\">Oiseau</option>
                </select>
            </div>

            <div class=\"form-group\">
                <label>Prix (DT) <span>*</span></label>
                <input type=\"number\" step=\"0.001\" name=\"prix\" required placeholder=\"0.000\">
            </div>

            <div class=\"form-group\">
                <label>Stock <span>*</span></label>
                <input type=\"number\" name=\"stock\" required placeholder=\"0\">
            </div>

            <div class=\"form-group\">
                <label>Poids</label>
                <input type=\"text\" name=\"poids\" placeholder=\"Ex: 3kg, 500g\">
            </div>

            <div class=\"form-group\">
                <label>Nom de l'image</label>
                <input type=\"file\" name=\"image\" placeholder=\"nourriture.jpg (dans public/image/Nourriture/)\">
            </div>

            <div class=\"form-group full-width\">
                <label>Description</label>
                <textarea name=\"description\" rows=\"4\" placeholder=\"Décrivez le produit...\"></textarea>
            </div>
        </div>

        <div class=\"form-actions\">
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"resetForm()\">Annuler</button>
            <button type=\"submit\" class=\"btn btn-primary\">📤 Soumettre l'annonce</button>
        </div>
    </form>

    <!-- Formulaire Accessoire -->
    <form id=\"form-accessoire\" class=\"form-card\" method=\"POST\" action=\"";
        // line 321
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_annonce_creer");
        yield "\">
        <h2>🎾 Annonce Accessoire</h2>
        <input type=\"hidden\" name=\"type\" value=\"accessoire\">
        
        <div class=\"form-grid\">
            <div class=\"form-group\">
                <label>Nom de l'accessoire <span>*</span></label>
                <input type=\"text\" name=\"titre\" required placeholder=\"Ex: Sac de transport\">
            </div>

            <div class=\"form-group\">
                <label>Catégorie <span>*</span></label>
                <select name=\"categorie\" required>
                    <option value=\"\">Choisir...</option>
                    <option value=\"sac\">Sac de transport</option>
                    <option value=\"jouet\">Jouet</option>
                    <option value=\"lit\">Lit / Coussin</option>
                    <option value=\"gamelle\">Gamelle</option>
                    <option value=\"laisse\">Laisse / Collier</option>
                    <option value=\"hygiene\">Hygiène</option>
                </select>
            </div>

            <div class=\"form-group\">
                <label>Prix (DT) <span>*</span></label>
                <input type=\"number\" step=\"0.001\" name=\"prix\" required placeholder=\"0.000\">
            </div>

            <div class=\"form-group\">
                <label>Stock <span>*</span></label>
                <input type=\"number\" name=\"stock\" required placeholder=\"0\">
            </div>

            <div class=\"form-group full-width\">
                <label>Nom de l'image</label>
                <input type=\"file\" name=\"image\" placeholder=\"accessoire.jpg (dans public/image/accessoires/)\">
            </div>

            <div class=\"form-group full-width\">
                <label>Description</label>
                <textarea name=\"description\" rows=\"4\" placeholder=\"Décrivez l'accessoire...\"></textarea>
            </div>
        </div>

        <div class=\"form-actions\">
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"resetForm()\">Annuler</button>
            <button type=\"submit\" class=\"btn btn-primary\">📤 Soumettre l'annonce</button>
        </div>
    </form>
</div>

<script>
    function selectType(type) {
        // Reset all
        document.querySelectorAll('.type-card').forEach(card => card.classList.remove('active'));
        document.querySelectorAll('.form-card').forEach(form => form.classList.remove('active'));

        // Activate selected
        event.target.closest('.type-card').classList.add('active');
        document.getElementById('form-' + type).classList.add('active');
    }

    function resetForm() {
        document.querySelectorAll('.type-card').forEach(card => card.classList.remove('active'));
        document.querySelectorAll('.form-card').forEach(form => {
            form.classList.remove('active');
            form.reset();
        });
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
        return "annonce/ajouter.html.twig";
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
        return array (  412 => 321,  355 => 267,  302 => 217,  273 => 190,  266 => 189,  76 => 6,  69 => 5,  55 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Ajouter une Annonce - HayawenTN{% endblock %}

{% block stylesheets %}
{{ parent() }}
<style>
    .annonce-container {
        max-width: 900px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-header h1 {
        font-size: 32px;
        color: #1F734F;
        margin-bottom: 10px;
    }

    .page-header p {
        color: #666;
        font-size: 16px;
    }

    .type-selector {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }

    .type-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        border: 3px solid transparent;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .type-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(31, 115, 79, 0.2);
    }

    .type-card.active {
        border-color: #1F734F;
        background: #f0fff4;
    }

    .type-icon {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .type-card h3 {
        font-size: 20px;
        color: #333;
        margin: 0;
    }

    .form-card {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        display: none;
    }

    .form-card.active {
        display: block;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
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

    .form-group label span {
        color: #ff4757;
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
        border-color: #1F734F;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-top: 30px;
    }

    .btn {
        padding: 14px 30px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 16px;
    }

    .btn-primary {
        background: #1F734F;
        color: white;
        flex: 1;
    }

    .btn-primary:hover {
        background: #1a5f42;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(31, 115, 79, 0.3);
    }

    .btn-secondary {
        background: #e0e0e0;
        color: #333;
    }

    .btn-secondary:hover {
        background: #d0d0d0;
    }

    .info-box {
        background: #e8f5e9;
        border-left: 4px solid #4caf50;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .info-box p {
        margin: 0;
        color: #2e7d32;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .type-selector {
            grid-template-columns: 1fr;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
{% endblock %}

{% block body %}
<div class=\"annonce-container\">
    <div class=\"page-header\">
        <h1>📢 Publier une Annonce</h1>
        <p>Partagez vos produits avec la communauté HayawenTN</p>
    </div>

    <div class=\"info-box\">
        <p>ℹ️ Votre annonce sera examinée par notre équipe avant d'être publiée sur le site.</p>
    </div>

    <!-- Sélection du type -->
    <div class=\"type-selector\">
        <div class=\"type-card\" onclick=\"selectType('animal')\">
            <div class=\"type-icon\">🐾</div>
            <h3>Animal</h3>
        </div>
        <div class=\"type-card\" onclick=\"selectType('nourriture')\">
            <div class=\"type-icon\">🍖</div>
            <h3>Nourriture</h3>
        </div>
        <div class=\"type-card\" onclick=\"selectType('accessoire')\">
            <div class=\"type-icon\">🎾</div>
            <h3>Accessoire</h3>
        </div>
    </div>

    <!-- Formulaire Animal -->
    <form id=\"form-animal\" class=\"form-card\" method=\"POST\" action=\"{{ path('app_annonce_creer') }}\">
        <h2>🐾 Annonce Animal</h2>
        <input type=\"hidden\" name=\"type\" value=\"animal\">
        
        <div class=\"form-grid\">
            <div class=\"form-group\">
                <label>Nom de l'animal <span>*</span></label>
                <input type=\"text\" name=\"titre\" required placeholder=\"Ex: Golden Retriever\">
            </div>

            <div class=\"form-group\">
                <label>Type <span>*</span></label>
                <select name=\"categorie\" required>
                    <option value=\"\">Choisir...</option>
                    <option value=\"chien\">Chien</option>
                    <option value=\"chat\">Chat</option>
                    <option value=\"lapin\">Lapin</option>
                    <option value=\"hamster\">Hamster</option>
                    <option value=\"oiseau\">Oiseau</option>
                </select>
            </div>

            <div class=\"form-group\">
                <label>Prix (DT) <span>*</span></label>
                <input type=\"number\" step=\"0.001\" name=\"prix\" required placeholder=\"0.000\">
            </div>

            <div class=\"form-group\">
                <label>Stock <span>*</span></label>
                <input type=\"number\" name=\"stock\" required placeholder=\"0\">
            </div>

            <div class=\"form-group full-width\">
                <label>Nom de l'image</label>
                <input type=\"file\" name=\"image\" placeholder=\"mon-animal.jpg (dans public/image/Animaux/)\">
            </div>

            <div class=\"form-group full-width\">
                <label>Description</label>
                <textarea name=\"description\" rows=\"4\" placeholder=\"Décrivez votre animal...\"></textarea>
            </div>
        </div>

        <div class=\"form-actions\">
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"resetForm()\">Annuler</button>
            <button type=\"submit\" class=\"btn btn-primary\">📤 Soumettre l'annonce</button>
        </div>
    </form>

    <!-- Formulaire Nourriture -->
    <form id=\"form-nourriture\" class=\"form-card\" method=\"POST\" action=\"{{ path('app_annonce_creer') }}\">
        <h2>🍖 Annonce Nourriture</h2>
        <input type=\"hidden\" name=\"type\" value=\"nourriture\">
        
        <div class=\"form-grid\">
            <div class=\"form-group\">
                <label>Nom du produit <span>*</span></label>
                <input type=\"text\" name=\"titre\" required placeholder=\"Ex: Croquettes Premium\">
            </div>

            <div class=\"form-group\">
                <label>Pour quel animal <span>*</span></label>
                <select name=\"categorie\" required>
                    <option value=\"\">Choisir...</option>
                    <option value=\"chien\">Chien</option>
                    <option value=\"chat\">Chat</option>
                    <option value=\"lapin\">Lapin</option>
                    <option value=\"oiseau\">Oiseau</option>
                </select>
            </div>

            <div class=\"form-group\">
                <label>Prix (DT) <span>*</span></label>
                <input type=\"number\" step=\"0.001\" name=\"prix\" required placeholder=\"0.000\">
            </div>

            <div class=\"form-group\">
                <label>Stock <span>*</span></label>
                <input type=\"number\" name=\"stock\" required placeholder=\"0\">
            </div>

            <div class=\"form-group\">
                <label>Poids</label>
                <input type=\"text\" name=\"poids\" placeholder=\"Ex: 3kg, 500g\">
            </div>

            <div class=\"form-group\">
                <label>Nom de l'image</label>
                <input type=\"file\" name=\"image\" placeholder=\"nourriture.jpg (dans public/image/Nourriture/)\">
            </div>

            <div class=\"form-group full-width\">
                <label>Description</label>
                <textarea name=\"description\" rows=\"4\" placeholder=\"Décrivez le produit...\"></textarea>
            </div>
        </div>

        <div class=\"form-actions\">
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"resetForm()\">Annuler</button>
            <button type=\"submit\" class=\"btn btn-primary\">📤 Soumettre l'annonce</button>
        </div>
    </form>

    <!-- Formulaire Accessoire -->
    <form id=\"form-accessoire\" class=\"form-card\" method=\"POST\" action=\"{{ path('app_annonce_creer') }}\">
        <h2>🎾 Annonce Accessoire</h2>
        <input type=\"hidden\" name=\"type\" value=\"accessoire\">
        
        <div class=\"form-grid\">
            <div class=\"form-group\">
                <label>Nom de l'accessoire <span>*</span></label>
                <input type=\"text\" name=\"titre\" required placeholder=\"Ex: Sac de transport\">
            </div>

            <div class=\"form-group\">
                <label>Catégorie <span>*</span></label>
                <select name=\"categorie\" required>
                    <option value=\"\">Choisir...</option>
                    <option value=\"sac\">Sac de transport</option>
                    <option value=\"jouet\">Jouet</option>
                    <option value=\"lit\">Lit / Coussin</option>
                    <option value=\"gamelle\">Gamelle</option>
                    <option value=\"laisse\">Laisse / Collier</option>
                    <option value=\"hygiene\">Hygiène</option>
                </select>
            </div>

            <div class=\"form-group\">
                <label>Prix (DT) <span>*</span></label>
                <input type=\"number\" step=\"0.001\" name=\"prix\" required placeholder=\"0.000\">
            </div>

            <div class=\"form-group\">
                <label>Stock <span>*</span></label>
                <input type=\"number\" name=\"stock\" required placeholder=\"0\">
            </div>

            <div class=\"form-group full-width\">
                <label>Nom de l'image</label>
                <input type=\"file\" name=\"image\" placeholder=\"accessoire.jpg (dans public/image/accessoires/)\">
            </div>

            <div class=\"form-group full-width\">
                <label>Description</label>
                <textarea name=\"description\" rows=\"4\" placeholder=\"Décrivez l'accessoire...\"></textarea>
            </div>
        </div>

        <div class=\"form-actions\">
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"resetForm()\">Annuler</button>
            <button type=\"submit\" class=\"btn btn-primary\">📤 Soumettre l'annonce</button>
        </div>
    </form>
</div>

<script>
    function selectType(type) {
        // Reset all
        document.querySelectorAll('.type-card').forEach(card => card.classList.remove('active'));
        document.querySelectorAll('.form-card').forEach(form => form.classList.remove('active'));

        // Activate selected
        event.target.closest('.type-card').classList.add('active');
        document.getElementById('form-' + type).classList.add('active');
    }

    function resetForm() {
        document.querySelectorAll('.type-card').forEach(card => card.classList.remove('active'));
        document.querySelectorAll('.form-card').forEach(form => {
            form.classList.remove('active');
            form.reset();
        });
    }
</script>
{% endblock %}", "annonce/ajouter.html.twig", "C:\\wamp64\\www\\mdw\\hayawentnSymfony\\templates\\annonce\\ajouter.html.twig");
    }
}
