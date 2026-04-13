<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="container-fluid">

    <!-- ===== PAGE HEADER ===== -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="section-icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-0" style="font-size:1.45rem;">Teaching Action Plan</h2>
                <p class="text-muted mb-0" style="font-size:0.82rem;">Course-outcome based structured planning for
                    academic accreditation</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary btn-sm px-3 py-2 fw-medium" id="exportPdfBtn"
                style="border-radius:8px;">
                <i class="fas fa-file-pdf me-2 text-danger"></i>Export PDF
            </button>
            <button class="btn btn-primary btn-sm px-4 py-2 fw-medium" id="saveAllPlansBtn" style="border-radius:8px;">
                <i class="fas fa-save me-2"></i>Save All Plans
            </button>
        </div>
    </div>

    <!-- ===== FILTER / CONTEXT CARD ===== -->
    <div class="card mb-4" style="border-radius:14px;">
        <div class="card-body py-3 px-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label text-uppercase fw-semibold"
                        style="font-size:0.72rem;letter-spacing:.5px;">Academic Year (CAY)</label>
                    <select class="form-select form-select-sm" id="selectCAY" style="border-radius:8px;">
                        <option value="2023-24">2023-2024</option>
                        <option value="2024-25" selected>2024-2025</option>
                        <option value="2025-26">2025-2026</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-uppercase fw-semibold"
                        style="font-size:0.72rem;letter-spacing:.5px;">School / Department</label>
                    <select class="form-select form-select-sm" id="selectDept" style="border-radius:8px;">
                        <option value="soai" selected>School of Artificial Intelligence</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-uppercase fw-semibold"
                        style="font-size:0.72rem;letter-spacing:.5px;">Subject</label>
                    <select class="form-select form-select-sm" id="selectSubject" style="border-radius:8px;">
                        <option value="">— Select Subject —</option>
                        <option value="CSG5_01001" data-semester="4">Java Programming (CSG5.01001) — Sem 4</option>
                        <option value="AIM5_03001" data-semester="4">Advance Data Science, AI &amp; ML (AIM5.03001) —
                            Sem 4</option>
                        <option value="AIM5_03002" data-semester="4">Advance Data Science, AI &amp; ML Lab (AIM5.03002)
                            — Sem 4</option>
                        <option value="CSG5_02005" data-semester="4">Analysis of Algorithm (CSG5.02005) — Sem 4</option>
                        <option value="DSC5_02004" data-semester="4">Data Integration and Processing (DSC5.02004) — Sem
                            4</option>
                        <option value="CSG5_02003" data-semester="4">Computer Networks (CSG5.02003) — Sem 4</option>
                        <option value="CSG5_02004" data-semester="4">Computer Networks Lab (CSG5.02004) — Sem 4</option>
                        <option value="AIM5_02003" data-semester="4">AI for Sustainability &amp; Ethics (AIM5.02003) —
                            Sem 4</option>
                        <option value="CYB5_01001" data-semester="4">Introduction to Cybersecurity (CYB5.01001) — Sem 4
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-uppercase fw-semibold"
                        style="font-size:0.72rem;letter-spacing:.5px;">Division &amp; Semester</label>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" id="selectDiv" style="border-radius:8px;">
                            <option>Batch 1</option>
                            <option>Batch 2</option>
                        </select>
                        <select class="form-select form-select-sm" id="selectSem" style="border-radius:8px;">
                            <option value="4" selected>Sem 4</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mt-3 d-flex align-items-center gap-3">
                <button class="btn btn-primary btn-sm px-4" id="loadPlanBtn" style="border-radius:8px;">
                    <i class="fas fa-table me-2"></i>Load Action Plan
                </button>
                <div id="planStatusBadge" class="d-none">
                    <span class="badge rounded-pill px-3 py-2" id="planStatusText"
                        style="font-size:0.78rem;background:var(--academic-blue);">
                        <i class="fas fa-circle-dot me-1"></i> Unsaved
                    </span>
                </div>
                <div id="lastSavedInfo" class="text-muted d-none" style="font-size:0.78rem;">
                    <i class="fas fa-clock me-1"></i>Last saved: <span id="lastSavedTime">—</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== EMPTY STATE ===== -->
    <div id="emptyState" class="card text-center py-5"
        style="border-radius:14px;border:2px dashed var(--border-color);">
        <div class="card-body py-4">
            <div class="mb-3" style="font-size:3.5rem;opacity:.25;"><i class="fas fa-chalkboard-teacher"></i></div>
            <h5 class="fw-bold text-muted mb-2">No Action Plan Loaded</h5>
            <p class="text-muted mb-3" style="font-size:0.88rem;max-width:400px;margin:0 auto;">Select a subject above
                and click <strong>Load Action Plan</strong> to view or create the teaching plan grid.</p>
        </div>
    </div>

    <!-- ===== ACTION PLAN TABLE SECTION ===== -->
    <div id="planSection" class="d-none">

        <!-- Sub-header: Course Owner + Class info -->
        <div class="card mb-3" style="border-radius:14px;border:1px solid var(--border-color);">
            <div class="card-body py-3 px-4">
                <div class="row align-items-center g-3">
                    <div class="col-auto">
                        <span class="text-uppercase fw-semibold me-2"
                            style="font-size:0.75rem;color:var(--text-secondary);letter-spacing:.4px;">Course
                            Owner:</span>
                        <input type="text" id="courseOwnerName"
                            class="form-control form-control-sm d-inline-block fw-semibold" placeholder="Faculty Name"
                            style="width:180px;border-radius:7px;" value="">
                    </div>
                    <div class="col-auto ms-md-auto text-end">
                        <span class="text-muted fw-medium" id="classInfoDisplay" style="font-size:0.88rem;"></span>
                    </div>
                    <div class="col-auto">
                        <span class="badge px-3 py-2" id="subjectCodeBadge"
                            style="background:var(--academic-blue);border-radius:8px;font-size:0.82rem;"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- The main planning table -->
        <div class="card section-card mb-4" style="border-radius:14px;">
            <div class="card-header d-flex align-items-center justify-content-between px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="section-icon"><i class="fas fa-list-check"></i></div>
                    <div>
                        <h6 class="fw-bold mb-0" id="planTableTitle">Action Plan</h6>
                        <small class="text-muted" id="planSubtitle"></small>
                    </div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <!-- CAY labels bar -->
                    <div class="d-flex gap-1">
                        <span class="badge px-3 py-2" id="cay1Label"
                            style="background:#e3f2fd;color:#1565c0;font-size:0.75rem;border-radius:7px;font-weight:600;"></span>
                        <span class="badge px-3 py-2" id="cayLabel"
                            style="background:#e8eaf6;color:var(--academic-blue);font-size:0.75rem;border-radius:7px;font-weight:600;"></span>
                        <span class="badge px-3 py-2" id="cay1PlusLabel"
                            style="background:#e8f5e9;color:#2e7d32;font-size:0.75rem;border-radius:7px;font-weight:600;"></span>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0" id="actionPlanTable" style="border-collapse:separate;border-spacing:0;">
                        <thead>
                            <tr style="background:linear-gradient(180deg,#f8fafc,#eef2f7);">
                                <th class="px-4 py-3"
                                    style="font-size:.72rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.5px;width:80px;border-bottom:2px solid var(--border-color);">
                                    CO No.</th>
                                <th class="px-4 py-3"
                                    style="font-size:.72rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.5px;min-width:260px;border-bottom:2px solid var(--border-color);">
                                    Course Outcome</th>
                                <th class="px-4 py-3 text-center" id="thCAY1"
                                    style="font-size:.72rem;font-weight:700;color:#1565c0;text-transform:uppercase;letter-spacing:.5px;min-width:220px;background:#f0f8ff;border-bottom:2px solid var(--border-color);">
                                    CAY-1 Plan</th>
                                <th class="px-4 py-3 text-center" id="thCAY"
                                    style="font-size:.72rem;font-weight:700;color:var(--academic-blue);text-transform:uppercase;letter-spacing:.5px;min-width:220px;background:#f0f0ff;border-bottom:2px solid var(--border-color);">
                                    CAY Plan</th>
                                <th class="px-4 py-3 text-center" id="thCAY1Plus"
                                    style="font-size:.72rem;font-weight:700;color:#2e7d32;text-transform:uppercase;letter-spacing:.5px;min-width:220px;background:#f0fff4;border-bottom:2px solid var(--border-color);">
                                    CAY+1 Improvement Plan</th>
                            </tr>
                        </thead>
                        <tbody id="actionPlanBody">
                            <!-- Dynamically injected rows -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Teaching Legend footer -->
            <div class="card-footer bg-white px-4 py-3 d-flex flex-wrap gap-3 align-items-center"
                style="border-top:1px solid var(--border-color);border-radius:0 0 14px 14px;">
                <span class="text-muted" style="font-size:0.75rem;font-weight:600;">Teaching Strategy Tags:</span>
                <span class="legend-chip"
                    style="background:#e3f2fd;border:1px solid #90caf9;color:#1565c0;font-size:.7rem;cursor:pointer;"
                    onclick="insertTag(event,'Lecture')"><i class="fas fa-chalkboard me-1"></i>Lecture</span>
                <span class="legend-chip"
                    style="background:#f3e5f5;border:1px solid #ce93d8;color:#6a1b9a;font-size:.7rem;cursor:pointer;"
                    onclick="insertTag(event,'Case Study')"><i class="fas fa-book-open me-1"></i>Case Study</span>
                <span class="legend-chip"
                    style="background:#e8f5e9;border:1px solid #a5d6a7;color:#2e7d32;font-size:.7rem;cursor:pointer;"
                    onclick="insertTag(event,'Problem Solving')"><i class="fas fa-puzzle-piece me-1"></i>Problem
                    Solving</span>
                <span class="legend-chip"
                    style="background:#fff3e0;border:1px solid #ffcc80;color:#e65100;font-size:.7rem;cursor:pointer;"
                    onclick="insertTag(event,'Group Discussion')"><i class="fas fa-users me-1"></i>Group
                    Discussion</span>
                <span class="legend-chip"
                    style="background:#fce4ec;border:1px solid #f48fb1;color:#880e4f;font-size:.7rem;cursor:pointer;"
                    onclick="insertTag(event,'Quiz / Assessment')"><i class="fas fa-question-circle me-1"></i>Quiz /
                    Assessment</span>
                <span class="legend-chip"
                    style="background:#e0f2f1;border:1px solid #80cbc4;color:#00695c;font-size:.7rem;cursor:pointer;"
                    onclick="insertTag(event,'Projects')"><i class="fas fa-project-diagram me-1"></i>Projects</span>
                <span class="legend-chip"
                    style="background:#f1f8e9;border:1px solid #aed581;color:#33691e;font-size:.7rem;cursor:pointer;"
                    onclick="insertTag(event,'PPT / Presentation')"><i class="fas fa-desktop me-1"></i>PPT /
                    Presentation</span>
            </div>
        </div>

        <!-- ===== SAVED PLANS TABLE ===== -->
        <div class="card section-card mb-4" style="border-radius:14px;">
            <div class="card-header d-flex align-items-center gap-3 px-4 py-3">
                <div class="section-icon section-icon-info"><i class="fas fa-history"></i></div>
                <div>
                    <h6 class="fw-bold mb-0">Saved Action Plans</h6>
                    <small class="text-muted">All previously saved plans for this subject</small>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0" id="savedPlansTable">
                        <thead>
                            <tr style="background:#f8fafc;">
                                <th
                                    style="font-size:.72rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.5px;padding:12px 20px;border-bottom:1px solid var(--border-color);">
                                    #</th>
                                <th
                                    style="font-size:.72rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.5px;padding:12px 20px;border-bottom:1px solid var(--border-color);">
                                    Subject</th>
                                <th
                                    style="font-size:.72rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.5px;padding:12px 20px;border-bottom:1px solid var(--border-color);">
                                    CAY</th>
                                <th
                                    style="font-size:.72rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.5px;padding:12px 20px;border-bottom:1px solid var(--border-color);">
                                    Faculty</th>
                                <th
                                    style="font-size:.72rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.5px;padding:12px 20px;border-bottom:1px solid var(--border-color);">
                                    Saved At</th>
                                <th
                                    style="font-size:.72rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.5px;padding:12px 20px;border-bottom:1px solid var(--border-color);">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody id="savedPlansBody">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4" style="font-size:.85rem;">No saved
                                    plans yet for this subject.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /planSection -->

</div><!-- /container-fluid -->


<!-- ===== VIEW PLAN MODAL ===== -->
<div class="modal fade" id="viewPlanModal" tabindex="-1" aria-labelledby="viewPlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius:14px;overflow:hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4"
                style="background:linear-gradient(135deg,#1a237e,#283593);">
                <div>
                    <h5 class="modal-title fw-bold text-white" id="viewPlanModalLabel"><i
                            class="fas fa-eye me-2"></i>Teaching Action Plan — View</h5>
                    <p class="text-white opacity-75 mb-0 mt-1" style="font-size:.82rem;" id="viewPlanMeta"></p>
                </div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="viewPlanBody"></div>
            <div class="modal-footer border-0 bg-light px-4 py-3">
                <button class="btn btn-outline-secondary px-4" data-bs-dismiss="modal"
                    style="border-radius:8px;">Close</button>
                <button class="btn btn-primary px-4" id="loadIntoPlanBtn" style="border-radius:8px;"><i
                        class="fas fa-edit me-2"></i>Load for Editing</button>
            </div>
        </div>
    </div>
</div>

<!-- ===== TOAST NOTIFICATIONS ===== -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:2000;">
    <div id="actionPlanToast" class="toast align-items-center text-white border-0 shadow-lg" role="alert"
        style="border-radius:10px;min-width:280px;">
        <div class="d-flex">
            <div class="toast-body fw-medium d-flex align-items-center gap-2" id="toastBody">
                <i class="fas fa-check-circle fs-5"></i><span id="toastMsg">Saved successfully!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>


<style>
    /* ---- Action Plan specific styles ---- */
    .ap-textarea {
        width: 100%;
        min-height: 90px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 0.83rem;
        line-height: 1.65;
        color: var(--text-primary);
        resize: vertical;
        background: #fcfcfe;
        transition: border-color .2s, box-shadow .2s;
        font-family: 'Inter', sans-serif;
    }

    .ap-textarea:focus {
        outline: none;
        border-color: var(--academic-blue);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(26, 35, 126, .1);
    }

    .ap-textarea.cay1 {
        background: #f0f8ff;
        border-color: #90caf9;
    }

    .ap-textarea.cay {
        background: #f0f0ff;
        border-color: #9fa8da;
    }

    .ap-textarea.cay1p {
        background: #f0fff4;
        border-color: #a5d6a7;
    }

    .ap-textarea:focus.cay1 {
        border-color: #1565c0;
    }

    .ap-textarea:focus.cay {
        border-color: var(--academic-blue);
    }

    .ap-textarea:focus.cay1p {
        border-color: #2e7d32;
    }

    .ap-plan-row {
        transition: background .2s;
    }

    .ap-plan-row:hover {
        background: #fafbff;
    }

    .ap-plan-row td {
        vertical-align: top;
        padding: 14px 16px !important;
        border-bottom: 1px solid #f1f5f9;
    }

    .ap-plan-row td:first-child {
        vertical-align: middle;
    }

    .co-num-badge-ap {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--academic-blue), #283593);
        color: #fff;
        font-weight: 800;
        font-size: .82rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .co-text-cell {
        font-size: .84rem;
        color: var(--text-secondary);
        line-height: 1.6;
    }

    .saved-plan-row:hover {
        background: #f8faff;
    }

    .saved-plan-row td {
        padding: 12px 20px !important;
        font-size: .85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    /* Column shading in table */
    #actionPlanTable td.col-cay1 {
        background: rgba(227, 242, 253, .35);
    }

    #actionPlanTable td.col-cay {
        background: rgba(232, 234, 246, .35);
    }

    #actionPlanTable td.col-cay1p {
        background: rgba(232, 245, 233, .35);
    }
</style>

<script>
    // ===========================================================
    //  DATA LAYER — subject & CO definitions (platform-integrated)
    // ===========================================================
    // ================================================================
    //  SCHOOL OF AI — SEMESTER IV (Batch 1 & 2) — REAL SUBJECT DATA
    // ================================================================
    const SUBJECTS_DB = {

        // 1. Java Programming — CSG5.01001 — Faculty: Rajesh Bhise
        'CSG5_01001': {
            name: 'Java Programming',
            code: 'CSG5.01001',
            department: 'School of AI',
            semester: 4,
            faculty: 'Rajesh Bhise',
            type: 'LW | PC | DSC(Major)',
            cos: [
                { no: 'CO1', desc: 'Understand and apply core Java concepts including data types, operators, control structures, and OOP principles such as encapsulation, inheritance, and polymorphism.' },
                { no: 'CO2', desc: 'Design and implement Java programs using classes, objects, interfaces, abstract classes, and exception handling mechanisms.' },
                { no: 'CO3', desc: 'Apply Java collection framework (ArrayList, HashMap, LinkedList) and generics to develop data-driven applications.' },
                { no: 'CO4', desc: 'Develop multi-threaded Java applications using thread lifecycle, synchronization, and concurrency utilities.' },
                { no: 'CO5', desc: 'Build file-based and network-based Java applications using I/O streams, serialization, and basic socket programming.' },
            ]
        },

        // 2. Advance Data Science, AI & ML — AIM5.03001 — Faculty: Sagar Shah
        'AIM5_03001': {
            name: 'Advance Data Science, AI & ML',
            code: 'AIM5.03001',
            department: 'School of AI',
            semester: 4,
            faculty: 'Sagar Shah',
            type: 'KL | PC | DSC(Major)',
            cos: [
                { no: 'CO1', desc: 'Analyze advanced supervised learning algorithms including ensemble methods (Random Forest, XGBoost, Gradient Boosting) and evaluate their performance on real-world datasets.' },
                { no: 'CO2', desc: 'Apply deep learning architectures (CNNs, RNNs, LSTMs) for image classification, time-series forecasting, and natural language processing tasks.' },
                { no: 'CO3', desc: 'Design and implement unsupervised learning models including clustering (K-Means, DBSCAN) and dimensionality reduction (PCA, t-SNE, UMAP) for exploratory data analysis.' },
                { no: 'CO4', desc: 'Develop end-to-end ML pipelines including feature engineering, hyperparameter tuning, cross-validation, and model deployment strategies.' },
                { no: 'CO5', desc: 'Evaluate ethical issues in AI/ML including bias, fairness, explainability (SHAP, LIME), and responsible deployment of predictive models.' },
            ]
        },

        // 3. Advance Data Science, AI & ML Lab — AIM5.03002 — Faculty: Sagar Shah
        'AIM5_03002': {
            name: 'Advance Data Science, AI & ML Lab',
            code: 'AIM5.03002',
            department: 'School of AI',
            semester: 4,
            faculty: 'Sagar Shah',
            type: 'LW | PC | DSC(Major)',
            cos: [
                { no: 'CO1', desc: 'Implement and compare advanced ML algorithms using Python libraries (scikit-learn, XGBoost) on benchmark datasets.' },
                { no: 'CO2', desc: 'Build and train deep learning models using TensorFlow/Keras for classification and regression tasks with performance evaluation.' },
                { no: 'CO3', desc: 'Apply data preprocessing, feature selection, and pipeline automation techniques on real-world structured and unstructured datasets.' },
                { no: 'CO4', desc: 'Conduct exploratory data analysis (EDA) using pandas, seaborn, and matplotlib to derive actionable insights from data.' },
                { no: 'CO5', desc: 'Deploy trained ML models using Flask/Streamlit and document experimental findings in structured laboratory reports.' },
            ]
        },

        // 4. Analysis of Algorithm — CSG5.02005 — Faculty: Sagar Shah
        'CSG5_02005': {
            name: 'Analysis of Algorithm',
            code: 'CSG5.02005',
            department: 'School of AI',
            semester: 4,
            faculty: 'Sagar Shah',
            type: 'KL | PC | DSC(Major)',
            cos: [
                { no: 'CO1', desc: 'Analyze algorithm complexity using asymptotic notations (Big-O, Omega, Theta) and apply recurrence relations to determine time and space complexity.' },
                { no: 'CO2', desc: 'Apply divide-and-conquer strategies (Merge Sort, Quick Sort, Binary Search) to design efficient algorithmic solutions.' },
                { no: 'CO3', desc: 'Design greedy algorithms (Huffman Coding, Kruskal, Prim) and dynamic programming solutions (Knapsack, LCS, Matrix Chain Multiplication) for optimization problems.' },
                { no: 'CO4', desc: 'Implement and analyze graph algorithms (BFS, DFS, Dijkstra, Bellman-Ford, Floyd-Warshall) for shortest path and network flow problems.' },
                { no: 'CO5', desc: 'Understand NP-completeness, reductions, and approximate algorithms for computationally hard problems.' },
            ]
        },

        // 5. Data Integration and Processing — DSC5.02004 — Faculty: Akash Kadam
        'DSC5_02004': {
            name: 'Data Integration and Processing',
            code: 'DSC5.02004',
            department: 'School of AI',
            semester: 4,
            faculty: 'Akash Kadam',
            type: 'LW | PC | DSC(Major)',
            cos: [
                { no: 'CO1', desc: 'Explain data integration concepts including ETL pipelines, data warehousing, data lakes, and heterogeneous data source management.' },
                { no: 'CO2', desc: 'Apply data cleaning, transformation, and normalization techniques to prepare raw datasets for analytics and machine learning workflows.' },
                { no: 'CO3', desc: 'Design and implement batch and real-time data processing pipelines using tools such as Apache Spark, Kafka, or equivalent frameworks.' },
                { no: 'CO4', desc: 'Integrate structured, semi-structured (JSON, XML), and unstructured data sources and perform schema mapping and data reconciliation.' },
                { no: 'CO5', desc: 'Evaluate data quality metrics, implement data governance practices, and apply privacy-preserving techniques in data processing workflows.' },
            ]
        },

        // 6. Computer Networks — CSG5.02003 — Faculty: Pranav More
        'CSG5_02003': {
            name: 'Computer Networks',
            code: 'CSG5.02003',
            department: 'School of AI',
            semester: 4,
            faculty: 'Pranav More',
            type: 'KL | PC | DSC(Major)',
            cos: [
                { no: 'CO1', desc: 'Describe network architectures, OSI and TCP/IP reference models and explain the role and functionality of each layer.' },
                { no: 'CO2', desc: 'Analyze data-link layer protocols including framing, error detection (CRC, Hamming), correction, and flow control mechanisms (Stop-and-Wait, Sliding Window).' },
                { no: 'CO3', desc: 'Apply routing algorithms (Dijkstra, Bellman-Ford) and examine IP addressing, subnetting, CIDR, and network layer protocols (ARP, ICMP, IPv4, IPv6).' },
                { no: 'CO4', desc: 'Evaluate transport layer protocols TCP and UDP, their connection management, congestion control, and error recovery mechanisms.' },
                { no: 'CO5', desc: 'Analyze application layer protocols (HTTP, DNS, FTP, SMTP, DHCP) and describe principles of network security (SSL/TLS, firewalls).' },
            ]
        },

        // 7. Computer Networks Lab — CSG5.02004 — Faculty: Pranav More
        'CSG5_02004': {
            name: 'Computer Networks Lab',
            code: 'CSG5.02004',
            department: 'School of AI',
            semester: 4,
            faculty: 'Pranav More',
            type: 'LW | PC | DSC(Major)',
            cos: [
                { no: 'CO1', desc: 'Configure and simulate basic network topologies using tools like Cisco Packet Tracer or GNS3 and analyze packet flow.' },
                { no: 'CO2', desc: 'Implement socket programming in Python/Java to demonstrate client-server communication using TCP and UDP protocols.' },
                { no: 'CO3', desc: 'Perform network packet capture and analysis using Wireshark to interpret protocol headers and diagnose network issues.' },
                { no: 'CO4', desc: 'Configure IP addressing, subnetting, static routing, and basic dynamic routing protocols (RIP/OSPF) on simulated routers.' },
                { no: 'CO5', desc: 'Demonstrate network security concepts by implementing firewall rules, VPN tunnels, and secure communication using SSL handshake analysis.' },
            ]
        },

        // 8. AI for Sustainability & Ethics — AIM5.02003 — Faculty: Jyoti Chawan
        'AIM5_02003': {
            name: 'AI for Sustainability & Ethics',
            code: 'AIM5.02003',
            department: 'School of AI',
            semester: 4,
            faculty: 'Jyoti Chawan',
            type: 'SD | Edx | MNG(Ability)',
            cos: [
                { no: 'CO1', desc: 'Explain key global sustainability challenges (climate change, energy, water, waste, agriculture) and the role of Artificial Intelligence in addressing them through smart solutions.' },
                { no: 'CO2', desc: 'Identify and analyze sustainability problems that can be modeled using AI techniques such as machine learning, data analytics, and optimization.' },
                { no: 'CO3', desc: 'Apply basic AI concepts (data collection, feature selection, model selection) to design AI-based solutions for sustainable development scenarios aligned with UN SDGs.' },
                { no: 'CO4', desc: 'Design conceptual AI system architectures for real-world sustainability applications like smart energy management, waste monitoring, or water resource prediction.' },
                { no: 'CO5', desc: 'Evaluate the ethical, social, and environmental impacts of AI-driven sustainability solutions including issues of algorithmic bias, energy consumption of AI models, and responsible AI deployment.' },
            ]
        },

        // 9. Introduction to Cybersecurity — CYB5.01001 — Faculty: Pranav More
        'CYB5_01001': {
            name: 'Introduction to Cybersecurity',
            code: 'CYB5.01001',
            department: 'School of AI',
            semester: 4,
            faculty: 'Pranav More',
            type: 'KL | PC | DSC',
            cos: [
                { no: 'CO1', desc: 'Understand fundamental cybersecurity concepts including the CIA triad (Confidentiality, Integrity, Availability), common attack vectors, and threat landscape.' },
                { no: 'CO2', desc: 'Analyze cryptographic techniques including symmetric (AES, DES) and asymmetric (RSA, ECC) encryption, hashing algorithms, and digital signatures.' },
                { no: 'CO3', desc: 'Apply network security principles including firewalls, intrusion detection systems (IDS/IPS), VPNs, and secure protocol design (HTTPS, SSH).' },
                { no: 'CO4', desc: 'Evaluate common cybersecurity threats including malware, phishing, SQL injection, XSS, and social engineering, and apply appropriate countermeasures.' },
                { no: 'CO5', desc: 'Describe cybersecurity governance frameworks (ISO 27001, NIST), legal and ethical responsibilities, and incident response procedures.' },
            ]
        },
    };

    // ===========================================================
    //  SESSION-AWARE SUBJECT FILTERING
    //  When faculty logs in, only show their assigned subjects
    // ===========================================================
    (function filterSubjectsBySession() {
        const session = JSON.parse(localStorage.getItem('ennac_session') || 'null');
        if (!session || session.role !== 'faculty') return; // no session = show all

        const facultyName = session.name;
        const selectEl = document.getElementById('selectSubject');
        const options = selectEl.querySelectorAll('option[value]');

        options.forEach(opt => {
            const subKey = opt.value;
            if (!subKey) return; // skip the "— Select Subject —" placeholder
            const sub = SUBJECTS_DB[subKey];
            if (sub && sub.faculty !== facultyName) {
                opt.remove(); // hide subjects not assigned to this faculty
            }
        });

        // Auto-fill the Course Owner name when page loads
        const ownerInput = document.getElementById('courseOwnerName');
        if (ownerInput) ownerInput.value = facultyName;

        // Show welcome message in header subtitle
        const subtitleEl = document.querySelector('.container-fluid .text-muted.mb-0');
        if (subtitleEl) {
            subtitleEl.innerHTML = `Welcome, <strong>${facultyName}</strong> — your assigned subjects are shown below`;
        }
    })();

    // ===========================================================
    //  STATE
    // ===========================================================
    let currentSubjectCode = null;
    let currentCAY = '2024-25';
    let lastFocusedTextarea = null;
    let viewingPlanKey = null;

    // ===========================================================
    //  STORAGE HELPERS
    // ===========================================================
    function storageKey(subjectCode, cay) {
        return `ennac_tap_${subjectCode}_${cay}`;
    }

    function savePlan(subjectCode, cay, planData) {
        const key = storageKey(subjectCode, cay);
        const existing = JSON.parse(localStorage.getItem('ennac_tap_index') || '[]');
        const idx = existing.findIndex(e => e.key === key);
        const entry = {
            key,
            subjectCode,
            subjectName: SUBJECTS_DB[subjectCode]?.name || subjectCode,
            cay,
            faculty: document.getElementById('courseOwnerName').value || '—',
            savedAt: new Date().toISOString()
        };
        if (idx === -1) existing.push(entry); else existing[idx] = entry;
        localStorage.setItem('ennac_tap_index', JSON.stringify(existing));
        localStorage.setItem(key, JSON.stringify(planData));
    }

    function loadPlan(subjectCode, cay) {
        const key = storageKey(subjectCode, cay);
        const raw = localStorage.getItem(key);
        return raw ? JSON.parse(raw) : null;
    }

    function getAllSavedPlansForSubject(subjectCode) {
        const index = JSON.parse(localStorage.getItem('ennac_tap_index') || '[]');
        return index.filter(e => e.subjectCode === subjectCode);
    }

    // ===========================================================
    //  CAY label helpers
    // ===========================================================
    function computeCAYLabels(cay) {
        // cay e.g. "2024-25"
        const parts = cay.split('-');
        const startYear = parseInt(parts[0]);
        function fmt(y) { return `${y}-${String(y + 1).slice(-2)}`; }
        return {
            cay1: fmt(startYear - 1),
            cay: cay,
            cay1p: fmt(startYear + 1)
        };
    }

    // ===========================================================
    //  BUILD TABLE ROWS
    // ===========================================================
    function buildPlanRows(subjectCode, savedData) {
        const subject = SUBJECTS_DB[subjectCode];
        if (!subject) return;
        const tbody = document.getElementById('actionPlanBody');
        tbody.innerHTML = '';
        subject.cos.forEach((co, i) => {
            const sd = savedData ? (savedData.cos || {})[co.no] || {} : {};
            const row = document.createElement('tr');
            row.className = 'ap-plan-row';
            row.dataset.coNo = co.no;
            row.innerHTML = `
            <td class="text-center px-3">
                <div class="co-num-badge-ap">${co.no}</div>
            </td>
            <td class="col-co px-4">
                <div class="co-text-cell">${co.desc}</div>
            </td>
            <td class="col-cay1 px-3">
                <textarea class="ap-textarea cay1"
                    id="ta_cay1_${co.no}"
                    data-co="${co.no}" data-col="cay1"
                    placeholder="Describe teaching strategy for ${co.no} used in previous academic year…">${sd.cay1 || ''}</textarea>
            </td>
            <td class="col-cay px-3">
                <textarea class="ap-textarea cay"
                    id="ta_cay_${co.no}"
                    data-co="${co.no}" data-col="cay"
                    placeholder="Describe current year teaching approach for ${co.no}…">${sd.cay || ''}</textarea>
            </td>
            <td class="col-cay1p px-3">
                <textarea class="ap-textarea cay1p"
                    id="ta_cay1p_${co.no}"
                    data-co="${co.no}" data-col="cay1p"
                    placeholder="Describe improvement plans for ${co.no} in next academic year…">${sd.cay1p || ''}</textarea>
            </td>`;
            tbody.appendChild(row);
        });

        // Track last focused textarea for tag insertion
        tbody.querySelectorAll('.ap-textarea').forEach(ta => {
            ta.addEventListener('focus', () => { lastFocusedTextarea = ta; });
            ta.addEventListener('input', () => {
                document.getElementById('planStatusBadge').classList.remove('d-none');
                document.getElementById('planStatusText').textContent = '✏ Unsaved changes';
            });
        });
    }

    // ===========================================================
    //  COLLECT PLAN DATA FROM TABLE
    // ===========================================================
    function collectPlanData() {
        const subject = SUBJECTS_DB[currentSubjectCode];
        if (!subject) return null;
        const cosData = {};
        subject.cos.forEach(co => {
            cosData[co.no] = {
                cay1: document.getElementById(`ta_cay1_${co.no}`)?.value || '',
                cay: document.getElementById(`ta_cay_${co.no}`)?.value || '',
                cay1p: document.getElementById(`ta_cay1p_${co.no}`)?.value || ''
            };
        });
        return {
            subjectCode: currentSubjectCode,
            cay: currentCAY,
            faculty: document.getElementById('courseOwnerName').value,
            division: document.getElementById('selectDiv').value,
            semester: document.getElementById('selectSem').value,
            cos: cosData,
            savedAt: new Date().toISOString()
        };
    }

    // ===========================================================
    //  LOAD ACTION PLAN BUTTON
    // ===========================================================
    document.getElementById('loadPlanBtn').addEventListener('click', function () {
        const subCode = document.getElementById('selectSubject').value;
        if (!subCode) {
            showToast('Please select a subject first.', 'warning');
            return;
        }
        currentSubjectCode = subCode;
        currentCAY = document.getElementById('selectCAY').value;

        const labels = computeCAYLabels(currentCAY);
        const subject = SUBJECTS_DB[subCode];

        // Update header labels
        document.getElementById('cay1Label').textContent = `CAY-1: ${labels.cay1}`;
        document.getElementById('cayLabel').textContent = `CAY: ${labels.cay}`;
        document.getElementById('cay1PlusLabel').textContent = `CAY+1: ${labels.cay1p}`;
        document.getElementById('thCAY1').textContent = `CAY-1 Plan (${labels.cay1})`;
        document.getElementById('thCAY').textContent = `CAY Plan (${labels.cay})`;
        document.getElementById('thCAY1Plus').textContent = `CAY+1 Improvement Plan (${labels.cay1p})`;
        document.getElementById('planTableTitle').textContent = `Action Plan — ${subject.name}`;
        document.getElementById('planSubtitle').textContent = `${subject.code} | ${subject.cos.length} Course Outcomes${subject.type ? '  |  ' + subject.type : ''}`;
        document.getElementById('subjectCodeBadge').textContent = `${subject.code} — Sem ${subject.semester}`;
        document.getElementById('classInfoDisplay').textContent =
            `School of AI  |  ${document.getElementById('selectDiv').value}  |  Sem ${document.getElementById('selectSem').value}  |  CAY: ${currentCAY}`;

        // Try loading saved plan
        const saved = loadPlan(subCode, currentCAY);
        if (saved) {
            document.getElementById('courseOwnerName').value = saved.faculty || subject.faculty || '';
            document.getElementById('lastSavedTime').textContent = new Date(saved.savedAt).toLocaleString();
            document.getElementById('lastSavedInfo').classList.remove('d-none');
            document.getElementById('planStatusBadge').classList.remove('d-none');
            document.getElementById('planStatusText').style.background = '#059669';
            document.getElementById('planStatusText').textContent = '✓ Plan loaded (saved)';
            showToast(`Existing plan loaded for ${subject.name} (${currentCAY}).`, 'success');
        } else {
            // Auto-fill faculty from subject database for fresh plans
            document.getElementById('courseOwnerName').value = subject.faculty || '';
            document.getElementById('lastSavedInfo').classList.add('d-none');
            document.getElementById('planStatusBadge').classList.add('d-none');
        }

        buildPlanRows(subCode, saved);
        renderSavedPlansTable(subCode);

        document.getElementById('emptyState').classList.add('d-none');
        document.getElementById('planSection').classList.remove('d-none');

        // Scroll to plan
        document.getElementById('planSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    // ===========================================================
    //  SAVE ALL PLANS
    // ===========================================================
    document.getElementById('saveAllPlansBtn').addEventListener('click', function () {
        if (!currentSubjectCode) { showToast('Load a plan first.', 'warning'); return; }
        const data = collectPlanData();
        if (!data) return;
        savePlan(currentSubjectCode, currentCAY, data);
        renderSavedPlansTable(currentSubjectCode);

        // Update status UI
        document.getElementById('planStatusBadge').classList.remove('d-none');
        document.getElementById('planStatusText').style.background = '#059669';
        document.getElementById('planStatusText').textContent = '✓ Saved';
        document.getElementById('lastSavedInfo').classList.remove('d-none');
        document.getElementById('lastSavedTime').textContent = new Date().toLocaleString();

        showToast('Teaching Action Plan saved successfully!', 'success');
    });

    // ===========================================================
    //  RENDER SAVED PLANS TABLE
    // ===========================================================
    function renderSavedPlansTable(subjectCode) {
        const plans = getAllSavedPlansForSubject(subjectCode);
        const tbody = document.getElementById('savedPlansBody');
        if (plans.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4" style="font-size:.85rem;">No saved plans yet for this subject.</td></tr>`;
            return;
        }
        tbody.innerHTML = '';
        plans.sort((a, b) => new Date(b.savedAt) - new Date(a.savedAt));
        plans.forEach((p, i) => {
            const tr = document.createElement('tr');
            tr.className = 'saved-plan-row';
            tr.innerHTML = `
            <td class="fw-semibold text-muted">${i + 1}</td>
            <td>
                <span class="badge px-2 py-1 me-2" style="background:var(--academic-blue);font-size:.7rem;">${p.subjectCode}</span>
                ${p.subjectName}
            </td>
            <td><span class="badge px-2 py-1" style="background:#e8eaf6;color:var(--academic-blue);font-size:.75rem;">${p.cay}</span></td>
            <td>${p.faculty || '—'}</td>
            <td class="text-muted" style="font-size:.8rem;">${new Date(p.savedAt).toLocaleString()}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary me-1 px-2 py-1" style="border-radius:6px;font-size:.78rem;" onclick="viewSavedPlan('${p.key}')">
                    <i class="fas fa-eye me-1"></i>View
                </button>
                <button class="btn btn-sm btn-outline-danger px-2 py-1" style="border-radius:6px;font-size:.78rem;" onclick="deleteSavedPlan('${p.key}','${subjectCode}')">
                    <i class="fas fa-trash"></i>
                </button>
            </td>`;
            tbody.appendChild(tr);
        });
    }

    // ===========================================================
    //  VIEW SAVED PLAN MODAL
    // ===========================================================
    function viewSavedPlan(key) {
        const raw = localStorage.getItem(key);
        if (!raw) return;
        const plan = JSON.parse(raw);
        viewingPlanKey = key;
        const subject = SUBJECTS_DB[plan.subjectCode] || { name: plan.subjectCode, cos: [] };
        const labels = computeCAYLabels(plan.cay);

        document.getElementById('viewPlanMeta').textContent =
            `${subject.name} (${plan.subjectCode}) | CAY: ${plan.cay} | Faculty: ${plan.faculty || '—'} | Saved: ${new Date(plan.savedAt).toLocaleString()}`;

        let html = `<div class="table-responsive">
        <table class="table table-bordered" style="font-size:.83rem;border-radius:8px;overflow:hidden;">
        <thead style="background:linear-gradient(135deg,#1a237e,#283593);color:#fff;">
            <tr>
                <th class="px-3 py-3" style="width:80px;">CO No.</th>
                <th class="px-3 py-3" style="min-width:240px;">Course Outcome</th>
                <th class="px-3 py-3 text-center" style="background:rgba(0,0,0,.15);">CAY-1 Plan<br><small style="font-weight:400;opacity:.8;">${labels.cay1}</small></th>
                <th class="px-3 py-3 text-center" style="background:rgba(0,0,0,.15);">CAY Plan<br><small style="font-weight:400;opacity:.8;">${labels.cay}</small></th>
                <th class="px-3 py-3 text-center" style="background:rgba(0,0,0,.15);">CAY+1 Plan<br><small style="font-weight:400;opacity:.8;">${labels.cay1p}</small></th>
            </tr>
        </thead><tbody>`;
        subject.cos.forEach(co => {
            const d = plan.cos?.[co.no] || {};
            html += `<tr>
            <td class="text-center fw-bold" style="color:var(--academic-blue);">${co.no}</td>
            <td style="color:var(--text-secondary);line-height:1.6;">${co.desc}</td>
            <td style="background:#f0f8ff;">${d.cay1 || '<span class="text-muted fst-italic" style="font-size:.78rem;">Not filled</span>'}</td>
            <td style="background:#f0f0ff;">${d.cay || '<span class="text-muted fst-italic" style="font-size:.78rem;">Not filled</span>'}</td>
            <td style="background:#f0fff4;">${d.cay1p || '<span class="text-muted fst-italic" style="font-size:.78rem;">Not filled</span>'}</td>
        </tr>`;
        });
        html += '</tbody></table></div>';
        document.getElementById('viewPlanBody').innerHTML = html;
        new bootstrap.Modal(document.getElementById('viewPlanModal')).show();
    }

    document.getElementById('loadIntoPlanBtn').addEventListener('click', function () {
        if (!viewingPlanKey) return;
        const raw = localStorage.getItem(viewingPlanKey);
        if (!raw) return;
        const plan = JSON.parse(raw);
        // Set selectors
        document.getElementById('selectSubject').value = plan.subjectCode;
        document.getElementById('selectCAY').value = plan.cay;
        bootstrap.Modal.getInstance(document.getElementById('viewPlanModal')).hide();
        document.getElementById('loadPlanBtn').click();
    });

    // ===========================================================
    //  DELETE SAVED PLAN
    // ===========================================================
    function deleteSavedPlan(key, subjectCode) {
        if (!confirm('Delete this saved plan? This cannot be undone.')) return;
        localStorage.removeItem(key);
        const index = JSON.parse(localStorage.getItem('ennac_tap_index') || '[]');
        const updated = index.filter(e => e.key !== key);
        localStorage.setItem('ennac_tap_index', JSON.stringify(updated));
        renderSavedPlansTable(subjectCode);
        showToast('Plan deleted.', 'danger');
    }

    // ===========================================================
    //  TAG INSERTION
    // ===========================================================
    function insertTag(event, tag) {
        if (!lastFocusedTextarea) {
            showToast('Click inside a plan cell first, then click a tag.', 'warning');
            return;
        }
        const ta = lastFocusedTextarea;
        const start = ta.selectionStart;
        const end = ta.selectionEnd;
        const before = ta.value.substring(0, start);
        const after = ta.value.substring(end);
        const insert = (before.length > 0 && !before.endsWith('\n') && !before.endsWith(' ')) ? `, ${tag}` : tag;
        ta.value = before + insert + after;
        ta.selectionStart = ta.selectionEnd = start + insert.length;
        ta.focus();
        ta.dispatchEvent(new Event('input'));
    }

    // ===========================================================
    //  TOAST HELPER
    // ===========================================================
    function showToast(msg, type = 'success') {
        const colors = { success: '#059669', warning: '#d97706', danger: '#dc2626', info: '#0891b2' };
        const icons = { success: 'fa-check-circle', warning: 'fa-exclamation-triangle', danger: 'fa-trash', info: 'fa-info-circle' };
        const el = document.getElementById('actionPlanToast');
        el.style.background = colors[type] || colors.success;
        document.getElementById('toastBody').innerHTML = `<i class="fas ${icons[type] || icons.success} fs-5"></i><span>${msg}</span>`;
        const toast = bootstrap.Toast.getOrCreateInstance(el, { delay: 3500 });
        toast.show();
    }

    // ===========================================================
    //  EXPORT PDF (print the plan section)
    // ===========================================================
    document.getElementById('exportPdfBtn').addEventListener('click', function () {
        if (!currentSubjectCode) { showToast('Load a plan first.', 'warning'); return; }
        window.print();
    });
</script>

<?php include '../includes/footer.php'; ?>