
<?php
session_start();

// Step navigation

$step = isset($_GET['step']) ? intval($_GET['step']) : 1;

// Clear session answers if starting at step 1 (fresh form)
if ($step === 1 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    unset($_SESSION['answers']);
}

// Handle form submission for each step
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        // Go to previous step
        $step = max(1, $step - 1);
        header('Location: index.php?step=' . $step);
        exit;
    } else {
        $_SESSION['answers'][$step] = $_POST['answers'];
        // Go to next step
        $step++;
        header('Location: index.php?step=' . $step);
        exit;
    }
}

// Gather all answers so far
$answers = isset($_SESSION['answers']) ? $_SESSION['answers'] : [];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CFA Finance Tool - Situation Analysis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>CFA International Crane Foundation Finance Tool</h1>
        <form method="post">
            <?php if ($step === 1): ?>
                <!-- Step 1: Lead Individuals and Organizations -->
                <div class="step">
                    <h2>STEP 1: Situation Analysis</h2>
                    <label>Name of person leading this process *:<br><input type="text" name="answers[name]" required value="<?= htmlspecialchars($answers[1]['name'] ?? '') ?>"></label><br>
                    <label>Position:<br><input type="text" name="answers[position]" value="<?= htmlspecialchars($answers[1]['position'] ?? '') ?>"></label><br>
                    <label>Lead Organization *:<br><input type="text" name="answers[organization]" required value="<?= htmlspecialchars($answers[1]['organization'] ?? '') ?>"></label><br>
                    <label>Email contact *:<br><input type="email" name="answers[email]" required value="<?= htmlspecialchars($answers[1]['email'] ?? '') ?>"></label><br>
                    <label>Organization Description:<br><input type="text" name="answers[description]" value="<?= htmlspecialchars($answers[1]['description'] ?? '') ?>"></label><br>
                    <label>Other key individuals and organizations involved in this process:<br><textarea name="answers[other_orgs]"><?= htmlspecialchars($answers[1]['other_orgs'] ?? '') ?></textarea></label>
                    <label>Link to Management Plan, Business Plan, or Strategic Plan:<br><input type="text" name="answers[plan_link]" value="<?= htmlspecialchars($answers[1]['plan_link'] ?? '') ?>"></label>
                </div>
                <div class="step">
                    <h2>1.1. Target "Site of Interest"</h2>
                    <label>Describe the area of focus (include surrounding area if threats come from beyond):<br><textarea name="answers[site_description]"><?= htmlspecialchars($answers[1]['site_description'] ?? '') ?></textarea></label>
                </div>
                <div class="step">
                    <h2>1.2. Top 5 Natural Assets</h2>
                    <div id="assets-list">
                        <?php
                        $assets = $answers[1]['natural_assets'] ?? [''];
                        foreach ($assets as $idx => $asset): ?>
                            <label>Asset <?= $idx + 1 ?>:<input type="text" name="answers[natural_assets][]" value="<?= htmlspecialchars($asset) ?>"></label><br>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addAsset()">Add Asset</button>
                </div>
                <div class="step">
                    <h2>1.3. Top 5 Ecosystem Services (ES)</h2>
                    <div id="services-list">
                        <?php
                        $services = $answers[1]['ecosystem_services'] ?? [''];
                        foreach ($services as $idx => $service): ?>
                            <label>Service <?= $idx + 1 ?>:<input type="text" name="answers[ecosystem_services][]" value="<?= htmlspecialchars($service) ?>"></label><br>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addService()">Add Service</button>
                    <label>Key Beneficiaries of ES:<br><textarea name="answers[es_beneficiaries]"><?= htmlspecialchars($answers[1]['es_beneficiaries'] ?? '') ?></textarea></label>
                </div>
                <div class="step">
                    <h2>1.4. Top 5 Conservation and Sustainable Development Outcomes (Goals)</h2>
                    <div id="outcomes-list">
                        <?php
                        $outcomes = $answers[1]['outcomes'] ?? [''];
                        foreach ($outcomes as $idx => $outcome): ?>
                            <label>Outcome <?= $idx + 1 ?>:<input type="text" name="answers[outcomes][]" value="<?= htmlspecialchars($outcome) ?>"></label><br>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addOutcome()">Add Outcome</button>
                </div>
                <div class="step">
                    <h2>1.5. Threats & Underlying Drivers</h2>
                    <table style="width:100%;margin-bottom:10px;">
                        <tr>
                            <th>Threat/Driver</th>
                            <th>Direct/Indirect</th>
                            <th>Organization(s) Responsible</th>
                            <th>Geographical Scale</th>
                            <th>Severity of Impact</th>
                            <th>Associated Outcomes</th>
                        </tr>
                        <?php
                        $threats = $answers[1]['threats'] ?? [['','','','','','']];
                        foreach ($threats as $idx => $threat): ?>
                            <tr>
                                <td><input type="text" name="answers[threats][<?= $idx ?>][name]" value="<?= htmlspecialchars($threat[0] ?? '') ?>"></td>
                                <td><input type="text" name="answers[threats][<?= $idx ?>][direct_indirect]" value="<?= htmlspecialchars($threat[1] ?? '') ?>"></td>
                                <td><input type="text" name="answers[threats][<?= $idx ?>][responsible]" value="<?= htmlspecialchars($threat[2] ?? '') ?>"></td>
                                <td><input type="text" name="answers[threats][<?= $idx ?>][scale]" value="<?= htmlspecialchars($threat[3] ?? '') ?>"></td>
                                <td><input type="text" name="answers[threats][<?= $idx ?>][severity]" value="<?= htmlspecialchars($threat[4] ?? '') ?>"></td>
                                <td><input type="text" name="answers[threats][<?= $idx ?>][outcomes]" value="<?= htmlspecialchars($threat[5] ?? '') ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <button type="button" onclick="addThreatRow()">Add Threat/Driver</button>
                </div>
                <div class="step">
                    <h2>1.6. Key Stakeholders</h2>
                    <table style="width:100%;margin-bottom:10px;">
                        <tr>
                            <th>Key Stakeholder</th>
                            <th>Sector</th>
                            <th>Type of Relationship Towards Nature</th>
                            <th>Relation Description</th>
                            <th>Interest in Ecosystem Health (Yes/No)</th>
                            <th>Power to Impact Desired Outcome (Yes/No)</th>
                            <th>Stakeholder Engagement Approach</th>
                        </tr>
                        <?php
                        $stakeholders = $answers[1]['stakeholders'] ?? [['','','','','','','']];
                        foreach ($stakeholders as $idx => $stakeholder): ?>
                            <tr>
                                <td><input type="text" name="answers[stakeholders][<?= $idx ?>][name]" value="<?= htmlspecialchars($stakeholder[0] ?? '') ?>"></td>
                                <td><input type="text" name="answers[stakeholders][<?= $idx ?>][sector]" value="<?= htmlspecialchars($stakeholder[1] ?? '') ?>"></td>
                                <td><input type="text" name="answers[stakeholders][<?= $idx ?>][relationship]" value="<?= htmlspecialchars($stakeholder[2] ?? '') ?>"></td>
                                <td><input type="text" name="answers[stakeholders][<?= $idx ?>][relation_desc]" value="<?= htmlspecialchars($stakeholder[3] ?? '') ?>"></td>
                                <td><input type="text" name="answers[stakeholders][<?= $idx ?>][interest]" value="<?= htmlspecialchars($stakeholder[4] ?? '') ?>"></td>
                                <td><input type="text" name="answers[stakeholders][<?= $idx ?>][power]" value="<?= htmlspecialchars($stakeholder[5] ?? '') ?>"></td>
                                <td><input type="text" name="answers[stakeholders][<?= $idx ?>][engagement]" value="<?= htmlspecialchars($stakeholder[6] ?? '') ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <button type="button" onclick="addStakeholderRow()">Add Stakeholder</button>
                </div>
                <script>
                function addAsset() {
                    var list = document.getElementById('assets-list');
                    var count = list.querySelectorAll('input').length + 1;
                    var label = document.createElement('label');
                    label.innerHTML = 'Asset ' + count + ':<input type="text" name="answers[natural_assets][]">';
                    list.appendChild(label);
                    list.appendChild(document.createElement('br'));
                }
                function addService() {
                    var list = document.getElementById('services-list');
                    var count = list.querySelectorAll('input').length + 1;
                    var label = document.createElement('label');
                    label.innerHTML = 'Service ' + count + ':<input type="text" name="answers[ecosystem_services][]">';
                    list.appendChild(label);
                    list.appendChild(document.createElement('br'));
                }
                function addOutcome() {
                    var list = document.getElementById('outcomes-list');
                    var count = list.querySelectorAll('input').length + 1;
                    var label = document.createElement('label');
                    label.innerHTML = 'Outcome ' + count + ':<input type="text" name="answers[outcomes][]">';
                    list.appendChild(label);
                    list.appendChild(document.createElement('br'));
                }
                function addThreatRow() {
                    var table = document.querySelector('div.step table');
                    var idx = table.rows.length - 1;
                    var row = table.insertRow(-1);
                    for (var i = 0; i < 6; i++) {
                        var cell = row.insertCell(i);
                        cell.innerHTML = '<input type="text" name="answers[threats]['+idx+']['+['name','direct_indirect','responsible','scale','severity','outcomes'][i]+']">';
                    }
                }
                function addStakeholderRow() {
                    var table = document.querySelectorAll('div.step table')[1];
                    var idx = table.rows.length - 1;
                    var row = table.insertRow(-1);
                    for (var i = 0; i < 7; i++) {
                        var cell = row.insertCell(i);
                        cell.innerHTML = '<input type="text" name="answers[stakeholders]['+idx+']['+['name','sector','relationship','relation_desc','interest','power','engagement'][i]+']">';
                    }
                }
                </script>
            <?php elseif ($step === 2): ?>
                <!-- Step 1.1: Target "Site of Interest" -->
                <div class="step">
                    <h2>Step 1.1: Target "Site of Interest"</h2>
                    <label>Describe the area of focus:<br><textarea name="answers[site_description]"><?= htmlspecialchars($answers[2]['site_description'] ?? '') ?></textarea></label>
                    <label>Link to Management/Business/Strategic Plan:<br><input type="text" name="answers[plan_link]" value="<?= htmlspecialchars($answers[2]['plan_link'] ?? '') ?>"></label>
                </div>
            <?php elseif ($step === 3): ?>
                <!-- Step 1.2: Top Natural Assets (dynamic) -->
                <div class="step">
                    <h2>Step 1.2: Top Natural Assets</h2>
                    <div id="assets-list">
                        <?php
                        $assets = $answers[3]['natural_assets'] ?? [''];
                        foreach ($assets as $idx => $asset): ?>
                            <label>Asset <?= $idx + 1 ?>:<input type="text" name="answers[natural_assets][]" value="<?= htmlspecialchars($asset) ?>"></label><br>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addAsset()">Add Asset</button>
                </div>
                <script>
                function addAsset() {
                    var list = document.getElementById('assets-list');
                    var count = list.querySelectorAll('input').length + 1;
                    var label = document.createElement('label');
                    label.innerHTML = 'Asset ' + count + ':<input type="text" name="answers[natural_assets][]">';
                    list.appendChild(label);
                    list.appendChild(document.createElement('br'));
                }
                </script>
            <?php elseif ($step === 4): ?>
                <!-- Step 1.3: Top Ecosystem Services & Beneficiaries (dynamic) -->
                <div class="step">
                    <h2>Step 1.3: Top Ecosystem Services & Beneficiaries</h2>
                    <div id="services-list">
                        <?php
                        $services = $answers[4]['ecosystem_services'] ?? [''];
                        foreach ($services as $idx => $service): ?>
                            <label>Service <?= $idx + 1 ?>:<input type="text" name="answers[ecosystem_services][]" value="<?= htmlspecialchars($service) ?>"></label><br>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addService()">Add Service</button>
                    <label>Key Beneficiaries of ES:<br><textarea name="answers[es_beneficiaries]"><?= htmlspecialchars($answers[4]['es_beneficiaries'] ?? '') ?></textarea></label>
                </div>
                <script>
                function addService() {
                    var list = document.getElementById('services-list');
                    var count = list.querySelectorAll('input').length + 1;
                    var label = document.createElement('label');
                    label.innerHTML = 'Service ' + count + ':<input type="text" name="answers[ecosystem_services][]">';
                    list.appendChild(label);
                    list.appendChild(document.createElement('br'));
                }
                </script>
            <?php elseif ($step === 5): ?>
                <!-- Step 1.4: Top Conservation and Sustainable Development Outcomes (dynamic) -->
                <div class="step">
                    <h2>Step 1.4: Top Conservation and Sustainable Development Outcomes</h2>
                    <div id="outcomes-list">
                        <?php
                        $outcomes = $answers[5]['outcomes'] ?? [''];
                        foreach ($outcomes as $idx => $outcome): ?>
                            <label>Outcome <?= $idx + 1 ?>:<input type="text" name="answers[outcomes][]" value="<?= htmlspecialchars($outcome) ?>"></label><br>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addOutcome()">Add Outcome</button>
                </div>
                <script>
                function addOutcome() {
                    var list = document.getElementById('outcomes-list');
                    var count = list.querySelectorAll('input').length + 1;
                    var label = document.createElement('label');
                    label.innerHTML = 'Outcome ' + count + ':<input type="text" name="answers[outcomes][]">';
                    list.appendChild(label);
                    list.appendChild(document.createElement('br'));
                }
                </script>
            <?php elseif ($step === 6): ?>
                <!-- Step 1.5: Threats & Underlying Drivers (dynamic) -->
                <div class="step">
                    <h2>Step 1.5: Threats & Underlying Drivers</h2>
                    <div id="threats-list">
                        <?php
                        $threats = $answers[6]['threats'] ?? [''];
                        foreach ($threats as $idx => $threat): ?>
                            <label>Threat/Driver <?= $idx + 1 ?>:<input type="text" name="answers[threats][]" value="<?= htmlspecialchars($threat) ?>"></label><br>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addThreat()">Add Threat/Driver</button>
                    <label>Direct/Indirect:<br><input type="text" name="answers[threats_direct_indirect]" value="<?= htmlspecialchars($answers[6]['threats_direct_indirect'] ?? '') ?>"></label>
                    <label>Responsible Organization(s):<br><input type="text" name="answers[threats_responsible]" value="<?= htmlspecialchars($answers[6]['threats_responsible'] ?? '') ?>"></label>
                    <label>Geographical Scale:<br><input type="text" name="answers[threats_scale]" value="<?= htmlspecialchars($answers[6]['threats_scale'] ?? '') ?>"></label>
                    <label>Severity of Impact:<br><input type="text" name="answers[threats_severity]" value="<?= htmlspecialchars($answers[6]['threats_severity'] ?? '') ?>"></label>
                    <label>Associated Outcomes:<br><input type="text" name="answers[threats_outcomes]" value="<?= htmlspecialchars($answers[6]['threats_outcomes'] ?? '') ?>"></label>
                </div>
                <script>
                function addThreat() {
                    var list = document.getElementById('threats-list');
                    var count = list.querySelectorAll('input').length + 1;
                    var label = document.createElement('label');
                    label.innerHTML = 'Threat/Driver ' + count + ':<input type="text" name="answers[threats][]">';
                    list.appendChild(label);
                    list.appendChild(document.createElement('br'));
                }
                </script>
            <?php elseif ($step === 7): ?>
                <!-- Step 1.6: Key Stakeholders (dynamic) -->
                <div class="step">
                    <h2>Step 1.6: Key Stakeholders</h2>
                    <div id="stakeholders-list">
                        <?php
                        $stakeholders = $answers[7]['stakeholders'] ?? [['name'=>'']];
                        foreach ($stakeholders as $idx => $stakeholder): ?>
                            <fieldset style="margin-bottom:10px;">
                                <legend>Stakeholder <?= $idx + 1 ?></legend>
                                <label>Name *:<input type="text" name="answers[stakeholders][<?= $idx ?>][name]" required value="<?= htmlspecialchars($stakeholder['name'] ?? '') ?>"></label><br>
                                <label>Sector:<input type="text" name="answers[stakeholders][<?= $idx ?>][sector]" value="<?= htmlspecialchars($stakeholder['sector'] ?? '') ?>"></label><br>
                                <label>Type of Relationship Towards Nature:<input type="text" name="answers[stakeholders][<?= $idx ?>][relationship]" value="<?= htmlspecialchars($stakeholder['relationship'] ?? '') ?>"></label><br>
                                <label>Relation Description:<input type="text" name="answers[stakeholders][<?= $idx ?>][relation_desc]" value="<?= htmlspecialchars($stakeholder['relation_desc'] ?? '') ?>"></label><br>
                                <label>Interest in Ecosystem Health (Yes/No):<input type="text" name="answers[stakeholders][<?= $idx ?>][interest]" value="<?= htmlspecialchars($stakeholder['interest'] ?? '') ?>"></label><br>
                                <label>Power to Impact Desired Outcome (Yes/No):<input type="text" name="answers[stakeholders][<?= $idx ?>][power]" value="<?= htmlspecialchars($stakeholder['power'] ?? '') ?>"></label><br>
                                <label>Stakeholder Engagement Approach:<input type="text" name="answers[stakeholders][<?= $idx ?>][engagement]" value="<?= htmlspecialchars($stakeholder['engagement'] ?? '') ?>"></label>
                            </fieldset>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addStakeholder()">Add Stakeholder</button>
                </div>
                <script>
                function addStakeholder() {
                    var list = document.getElementById('stakeholders-list');
                    var count = list.querySelectorAll('fieldset').length;
                    var fieldset = document.createElement('fieldset');
                    fieldset.style.marginBottom = '10px';
                    var legend = document.createElement('legend');
                    legend.innerText = 'Stakeholder ' + (count + 1);
                    fieldset.appendChild(legend);
                    fieldset.innerHTML += '<label>Name *:<input type="text" name="answers[stakeholders]['+count+'][name]" required></label><br>';
                    fieldset.innerHTML += '<label>Sector:<input type="text" name="answers[stakeholders]['+count+'][sector]"></label><br>';
                    fieldset.innerHTML += '<label>Type of Relationship Towards Nature:<input type="text" name="answers[stakeholders]['+count+'][relationship]"></label><br>';
                    fieldset.innerHTML += '<label>Relation Description:<input type="text" name="answers[stakeholders]['+count+'][relation_desc]"></label><br>';
                    fieldset.innerHTML += '<label>Interest in Ecosystem Health (Yes/No):<input type="text" name="answers[stakeholders]['+count+'][interest]"></label><br>';
                    fieldset.innerHTML += '<label>Power to Impact Desired Outcome (Yes/No):<input type="text" name="answers[stakeholders]['+count+'][power]"></label><br>';
                    fieldset.innerHTML += '<label>Stakeholder Engagement Approach:<input type="text" name="answers[stakeholders]['+count+'][engagement]"></label>';
                    list.appendChild(fieldset);
                }
                </script>
            <?php elseif ($step === 8): ?>
                <!-- Step 2: Site Management and Budget Planning -->
                <div class="step">
                    <h2>STEP 2: Site Management and Budget Planning</h2>
                    <h3>Table 2.1. Desired Conservation Outcomes</h3>
                    <div id="step2-outcomes-list">
                        <?php
                        $outcomes = $answers[8]['step2_outcomes'] ?? [''];
                        foreach ($outcomes as $idx => $outcome): ?>
                            <label>Outcome <?= $idx + 1 ?>:<input type="text" name="answers[step2_outcomes][]" value="<?= htmlspecialchars($outcome) ?>"></label><br>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addStep2Outcome()">Add Outcome</button>
                    <h3>Table 2.2. Outcome and Activity Planning & Cost</h3>
                    <table style="width:100%;margin-bottom:10px;">
                        <tr>
                            <th>Outcome</th>
                            <th>Output / Objective</th>
                            <th>Activity</th>
                            <th>Key Actor(s)</th>
                            <th>Historical Annual Operations Budget</th>
                            <th>Optimum Annual Budget</th>
                            <th>Optimum Capital Investment Budget (if needed)</th>
                        </tr>
                        <?php
                        $activities = $answers[8]['step2_activities'] ?? [['','','','','','','']];
                        foreach ($activities as $idx => $activity): ?>
                            <tr>
                                <td><input type="text" name="answers[step2_activities][<?= $idx ?>][outcome]" value="<?= htmlspecialchars($activity[0] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_activities][<?= $idx ?>][output]" value="<?= htmlspecialchars($activity[1] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_activities][<?= $idx ?>][activity]" value="<?= htmlspecialchars($activity[2] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_activities][<?= $idx ?>][actor]" value="<?= htmlspecialchars($activity[3] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_activities][<?= $idx ?>][historical_budget]" value="<?= htmlspecialchars($activity[4] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_activities][<?= $idx ?>][optimum_budget]" value="<?= htmlspecialchars($activity[5] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_activities][<?= $idx ?>][capital_budget]" value="<?= htmlspecialchars($activity[6] ?? '') ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <button type="button" onclick="addStep2ActivityRow()">Add Activity Row</button>
                    <h3>Table 2.3. Identify Current Finance Sources and Mechanisms</h3>
                    <table style="width:100%;margin-bottom:10px;">
                        <tr>
                            <th>Specific Finance Sources</th>
                            <th>Finance Source Category</th>
                            <th>Specific Finance Mechanism</th>
                            <th>Finance Mechanism Category</th>
                            <th>Estimated Annual $ Currently Received from Source</th>
                        </tr>
                        <?php
                        $finances = $answers[8]['step2_finances'] ?? [['','','','','']];
                        foreach ($finances as $idx => $finance): ?>
                            <tr>
                                <td><input type="text" name="answers[step2_finances][<?= $idx ?>][source]" value="<?= htmlspecialchars($finance[0] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_finances][<?= $idx ?>][category]" value="<?= htmlspecialchars($finance[1] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_finances][<?= $idx ?>][mechanism]" value="<?= htmlspecialchars($finance[2] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_finances][<?= $idx ?>][mechanism_category]" value="<?= htmlspecialchars($finance[3] ?? '') ?>"></td>
                                <td><input type="text" name="answers[step2_finances][<?= $idx ?>][annual]" value="<?= htmlspecialchars($finance[4] ?? '') ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <button type="button" onclick="addStep2FinanceRow()">Add Finance Source</button>
                </div>
                <script>
                function addStep2Outcome() {
                    var list = document.getElementById('step2-outcomes-list');
                    var count = list.querySelectorAll('input').length + 1;
                    var label = document.createElement('label');
                    label.innerHTML = 'Outcome ' + count + ':<input type="text" name="answers[step2_outcomes][]">';
                    list.appendChild(label);
                    list.appendChild(document.createElement('br'));
                }
                function addStep2ActivityRow() {
                    var table = document.querySelectorAll('div.step table')[0];
                    var idx = table.rows.length - 1;
                    var row = table.insertRow(-1);
                    for (var i = 0; i < 7; i++) {
                        var cell = row.insertCell(i);
                        cell.innerHTML = '<input type="text" name="answers[step2_activities]['+idx+']['+['outcome','output','activity','actor','historical_budget','optimum_budget','capital_budget'][i]+']">';
                    }
                }
                function addStep2FinanceRow() {
                    var table = document.querySelectorAll('div.step table')[1];
                    var idx = table.rows.length - 1;
                    var row = table.insertRow(-1);
                    for (var i = 0; i < 5; i++) {
                        var cell = row.insertCell(i);
                        cell.innerHTML = '<input type="text" name="answers[step2_finances]['+idx+']['+['source','category','mechanism','mechanism_category','annual'][i]+']">';
                    }
                }
                </script>
            <?php elseif ($step === 9): ?>
                <!-- Step 3: Review All Filters -->
                <div class="step">
                    <h2>STEP 3: Review All Filters</h2>
                    <h3>Filter A: Effective Use of Resources</h3>
                    <table style="width:100%;margin-bottom:10px;">
                        <tr>
                            <th>Outcome</th>
                            <th>Does Budget Currently Exist? (Yes/No)</th>
                            <th>Cost Efficiency (0-4)</th>
                            <th>Impact Likelihood (0-4)</th>
                            <th>Priority</th>
                            <th>Finance Solution</th>
                        </tr>
                        <?php
                        $filters = $answers[9]['filter_a'] ?? [['','','','','','']];
                        foreach ($filters as $idx => $filter): ?>
                            <tr>
                                <td><input type="text" name="answers[filter_a][<?= $idx ?>][outcome]" value="<?= htmlspecialchars($filter[0] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_a][<?= $idx ?>][budget]" value="<?= htmlspecialchars($filter[1] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_a][<?= $idx ?>][efficiency]" value="<?= htmlspecialchars($filter[2] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_a][<?= $idx ?>][likelihood]" value="<?= htmlspecialchars($filter[3] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_a][<?= $idx ?>][priority]" value="<?= htmlspecialchars($filter[4] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_a][<?= $idx ?>][solution]" value="<?= htmlspecialchars($filter[5] ?? '') ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <button type="button" onclick="addFilterARow()">Add Filter A Row</button>
                </div>
                <script>
                function addFilterARow() {
                    var table = document.querySelectorAll('div.step table')[2];
                    var idx = table.rows.length - 1;
                    var row = table.insertRow(-1);
                    for (var i = 0; i < 6; i++) {
                        var cell = row.insertCell(i);
                        cell.innerHTML = '<input type="text" name="answers[filter_a]['+idx+']['+['outcome','budget','efficiency','likelihood','priority','solution'][i]+']">';
                    }
                }
                </script>
            <?php elseif ($step === 10): ?>
                <!-- Filter B: Discourage Harmful Actions -->
                <div class="step">
                    <h2>Filter B: Discourage Harmful Actions</h2>
                    <table style="width:100%;margin-bottom:10px;">
                        <tr>
                            <th>Top Driver</th>
                            <th>Category</th>
                            <th>Organization(s) Responsible</th>
                            <th>Brainstorm Finance Solution</th>
                            <th>Rewrite as Finance Solution</th>
                        </tr>
                        <?php
                        $drivers = $answers[10]['filter_b'] ?? [['','','','','']];
                        foreach ($drivers as $idx => $driver): ?>
                            <tr>
                                <td><input type="text" name="answers[filter_b][<?= $idx ?>][driver]" value="<?= htmlspecialchars($driver[0] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_b][<?= $idx ?>][category]" value="<?= htmlspecialchars($driver[1] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_b][<?= $idx ?>][responsible]" value="<?= htmlspecialchars($driver[2] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_b][<?= $idx ?>][brainstorm]" value="<?= htmlspecialchars($driver[3] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_b][<?= $idx ?>][rewrite]" value="<?= htmlspecialchars($driver[4] ?? '') ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <button type="button" onclick="addFilterBRow()">Add Driver</button>
                </div>
                <!-- Filter C: Incentivize Positive Actions -->
                <div class="step">
                    <h2>Filter C: Incentivize Positive Actions</h2>
                    <table style="width:100%;margin-bottom:10px;">
                        <tr>
                            <th>Stakeholder</th>
                            <th>Behavioral Changes Brainstorm</th>
                            <th>Finance Mechanism / Solutions</th>
                            <th>Rewrite as Finance Solution</th>
                        </tr>
                        <?php
                        $stakeholders = $answers[10]['filter_c'] ?? [['','','','']];
                        foreach ($stakeholders as $idx => $stakeholder): ?>
                            <tr>
                                <td><input type="text" name="answers[filter_c][<?= $idx ?>][stakeholder]" value="<?= htmlspecialchars($stakeholder[0] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_c][<?= $idx ?>][behavior]" value="<?= htmlspecialchars($stakeholder[1] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_c][<?= $idx ?>][mechanism]" value="<?= htmlspecialchars($stakeholder[2] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_c][<?= $idx ?>][rewrite]" value="<?= htmlspecialchars($stakeholder[3] ?? '') ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <button type="button" onclick="addFilterCRow()">Add Stakeholder</button>
                </div>
                <!-- Filter D: Increase Capital for Conservation -->
                <div class="step">
                    <h2>Filter D: Increase Capital for Conservation</h2>
                    <table style="width:100%;margin-bottom:10px;">
                        <tr>
                            <th>Specific Finance Source</th>
                            <th>Finance Source Category</th>
                            <th>Source Familiarity</th>
                            <th>Specific Finance Mechanism</th>
                            <th>Finance Mechanism Category</th>
                            <th>Mechanism Familiarity</th>
                            <th>Brainstorm Opportunity Description</th>
                            <th>Rewrite as Finance Solution</th>
                        </tr>
                        <?php
                        $finances = $answers[10]['filter_d'] ?? [['','','','','','','','']];
                        foreach ($finances as $idx => $finance): ?>
                            <tr>
                                <td><input type="text" name="answers[filter_d][<?= $idx ?>][source]" value="<?= htmlspecialchars($finance[0] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_d][<?= $idx ?>][category]" value="<?= htmlspecialchars($finance[1] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_d][<?= $idx ?>][familiarity]" value="<?= htmlspecialchars($finance[2] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_d][<?= $idx ?>][mechanism]" value="<?= htmlspecialchars($finance[3] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_d][<?= $idx ?>][mechanism_category]" value="<?= htmlspecialchars($finance[4] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_d][<?= $idx ?>][mechanism_familiarity]" value="<?= htmlspecialchars($finance[5] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_d][<?= $idx ?>][opportunity]" value="<?= htmlspecialchars($finance[6] ?? '') ?>"></td>
                                <td><input type="text" name="answers[filter_d][<?= $idx ?>][rewrite]" value="<?= htmlspecialchars($finance[7] ?? '') ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    <button type="button" onclick="addFilterDRow()">Add Finance Source</button>
                </div>
                <script>
                function addFilterBRow() {
                    var table = document.querySelectorAll('div.step table')[3];
                    var idx = table.rows.length - 1;
                    var row = table.insertRow(-1);
                    for (var i = 0; i < 5; i++) {
                        var cell = row.insertCell(i);
                        cell.innerHTML = '<input type="text" name="answers[filter_b]['+idx+']['+['driver','category','responsible','brainstorm','rewrite'][i]+']">';
                    }
                }
                function addFilterCRow() {
                    var table = document.querySelectorAll('div.step table')[4];
                    var idx = table.rows.length - 1;
                    var row = table.insertRow(-1);
                    for (var i = 0; i < 4; i++) {
                        var cell = row.insertCell(i);
                        cell.innerHTML = '<input type="text" name="answers[filter_c]['+idx+']['+['stakeholder','behavior','mechanism','rewrite'][i]+']">';
                    }
                }
                function addFilterDRow() {
                    var table = document.querySelectorAll('div.step table')[5];
                    var idx = table.rows.length - 1;
                    var row = table.insertRow(-1);
                    for (var i = 0; i < 8; i++) {
                        var cell = row.insertCell(i);
                        cell.innerHTML = '<input type="text" name="answers[filter_d]['+idx+']['+['source','category','familiarity','mechanism','mechanism_category','mechanism_familiarity','opportunity','rewrite'][i]+']">';
                    }
                }
                </script>
            <?php elseif ($step === 11): ?>
                <!-- Step 3: Review All Filters -->
                <div class="step">
                    <h2>Step 3: Review All Filters</h2>
                    <label>Filter A: Effective Use of Resources<br><textarea name="answers[filter_a]"><?= htmlspecialchars($answers[11]['filter_a'] ?? '') ?></textarea></label>
                    <label>Filter B: Discourage Harmful Actions<br><textarea name="answers[filter_b]"><?= htmlspecialchars($answers[11]['filter_b'] ?? '') ?></textarea></label>
                    <label>Filter C: Incentivize Positive Actions<br><textarea name="answers[filter_c]"><?= htmlspecialchars($answers[11]['filter_c'] ?? '') ?></textarea></label>
                    <label>Filter D: Increase Capital for Conservation<br><textarea name="answers[filter_d]"><?= htmlspecialchars($answers[11]['filter_d'] ?? '') ?></textarea></label>
                </div>
            <?php elseif ($step === 12): ?>
                <!-- Table 7.1: Master List of Finance Solutions -->
                <div class="step">
                    <h2>Table 7.1: Master List of Finance Solutions</h2>
                    <label>Finance Solutions:<br><textarea name="answers[finance_solutions]"><?= htmlspecialchars($answers[12]['finance_solutions'] ?? '') ?></textarea></label>
                </div>
            <?php elseif ($step === 13): ?>
                <!-- Table 7.2: Scoring Criteria -->
                <div class="step">
                    <h2>Table 7.2: Scoring Criteria</h2>
                    <label>Impact on biodiversity:<br><input type="text" name="answers[score_biodiversity]" value="<?= htmlspecialchars($answers[13]['score_biodiversity'] ?? '') ?>"></label>
                    <label>Financial impact:<br><input type="text" name="answers[score_financial]" value="<?= htmlspecialchars($answers[13]['score_financial'] ?? '') ?>"></label>
                    <label>Social impact:<br><input type="text" name="answers[score_social]" value="<?= htmlspecialchars($answers[13]['score_social'] ?? '') ?>"></label>
                    <label>Likelihood of success:<br><input type="text" name="answers[score_success]" value="<?= htmlspecialchars($answers[13]['score_success'] ?? '') ?>"></label>
                </div>
            <?php elseif ($step === 14): ?>
                <!-- Additional Scoring/Assessment Questions -->
                <div class="step">
                    <h2>Additional Scoring/Assessment Questions</h2>
                    <label>Assessment Answers:<br><textarea name="answers[assessment_questions]"><?= htmlspecialchars($answers[14]['assessment_questions'] ?? '') ?></textarea></label>
                </div>
            <?php else: ?>
                <!-- Final step: Submit all answers to backend -->
                <div class="step">
                    <h2>Review & Submit</h2>
                    <p>All steps completed. Click below to submit your answers.</p>
                    <form method="post" action="submit.php">
                        <input type="hidden" name="user_id" value="<?= uniqid('user_') ?>">
                        <input type="hidden" name="answers" value='<?= htmlspecialchars(json_encode($answers)) ?>'>
                        <button type="submit">Submit All Answers</button>
                    </form>
                </div>
            <?php endif; ?>
            <?php if ($step <= 14): ?>
                <div style="display: flex; justify-content: space-between;">
                    <?php if ($step > 1): ?>
                        <button type="submit" name="back" value="1" style="margin-right:auto;">Back</button>
                    <?php else: ?>
                        <span></span>
                    <?php endif; ?>
                    <button type="submit" style="margin-left:auto;">Next</button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
