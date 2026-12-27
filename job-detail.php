<?php
require_once 'includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$job = null;

if ($id > 0) {
    $stmt = db()->prepare("SELECT * FROM jobs WHERE id = ? AND status = 'published'");
    $stmt->execute([$id]);
    $job = $stmt->fetch();
}

if (!$job) {
    redirect('jobs.php');
}

$title = $job['title'];
$subParts = array_filter([$job['category'], $job['location'], $job['job_type']]);
$sub = implode(' • ', $subParts);
$meta_desc = mb_strimwidth(strip_tags($job['description']), 0, 160, '...');
$canonical_url = 'https://adisoma.infy.click/job-detail.php?id=' . (int)$job['id'];
include 'includes/header.php';

// Fetch related openings (same category first, excluding current job)
$relStmt = db()->prepare("SELECT * FROM jobs WHERE status = 'published' AND id != ? ORDER BY (category = ?) DESC, id DESC LIMIT 3");
$relStmt->execute([$job['id'], $job['category']]);
$relatedJobs = $relStmt->fetchAll();
?>

<section class="s" style="padding-top: 35px; padding-bottom: 70px;">
    <div class="wrap" style="max-width: 920px;">
        <!-- Top Breadcrumb & Back Navigation Bar -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 28px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
            <nav aria-label="Breadcrumb" style="font-size: 14px; color: #64748b; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <a href="index.php" style="color: #0284c7; text-decoration: none; font-weight: 500;">Home</a>
                <span style="color: #cbd5e1;">/</span>
                <a href="jobs.php" style="color: #0284c7; text-decoration: none; font-weight: 500;">Jobs</a>
                <span style="color: #cbd5e1;">/</span>
                <span style="color: #1e293b; font-weight: 600;"><?= e(mb_strimwidth($job['title'], 0, 48, '...')) ?></span>
            </nav>
            <a href="jobs.php" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #334155; text-decoration: none; padding: 7px 16px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; transition: all 0.2s ease; box-shadow: 0 1px 3px rgba(15,23,42,0.05);">
                <span style="color: var(--o); font-weight: bold;">←</span> Back to All Jobs
            </a>
        </div>

        <!-- Job Header Summary Card -->
        <div class="job-detail-card" style="background: #ffffff; padding: 36px 40px; border-radius: 18px; box-shadow: 0 6px 28px rgba(15, 23, 42, 0.05); border: 1px solid #e2e8f0; border-top: 4px solid var(--o); margin-bottom: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px; padding-bottom: 24px; border-bottom: 1px solid #f1f5f9;">
                <div style="flex: 1; min-width: 260px;">
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 12px;">
                        <?php if (!empty($job['category'])): ?>
                            <span class="tag" style="margin:0; background:#e0f2fe; color:#0369a1; border-color:#bae6fd;"><?= e($job['category']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($job['job_type'])): ?>
                            <span class="tag" style="margin:0;">⏱️ <?= e($job['job_type']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h2 style="margin: 0 0 12px; font-size: 28px; line-height: 1.3; color: var(--n);">
                        <?= e($job['title']) ?>
                    </h2>
                    <div style="display: flex; gap: 18px; flex-wrap: wrap; font-size: 14px; color: #64748b;">
                        <?php if (!empty($job['location'])): ?>
                            <span>📍 <strong style="color:#334155;">Location:</strong> <?= e($job['location']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($job['experience'])): ?>
                            <span>💼 <strong style="color:#334155;">Experience:</strong> <?= e($job['experience']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($job['salary'])): ?>
                            <span>💰 <strong style="color:#334155;">Compensation:</strong> <?= e($job['salary']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($job['created_at'])): ?>
                            <span>🗓️ <strong style="color:#334155;">Posted:</strong> <?= date('M d, Y', strtotime($job['created_at'])) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="flex-shrink: 0;">
                    <a href="apply.php?id=<?= (int)$job['id'] ?>" class="btn" style="margin: 0; padding: 13px 28px; white-space: nowrap;">
                        Apply Now ➔
                    </a>
                </div>
            </div>

            <!-- Full Job Description -->
            <div style="padding-top: 28px;">
                <h3 style="margin: 0 0 16px; font-size: 20px; color: var(--n); font-weight: 700;">
                    Job Description
                </h3>
                <div class="article-body job-description-body" style="color: #334155; font-size: 16px; line-height: 1.8;">
                    <?= render_markdown_content($job['description']) ?>
                </div>
            </div>

            <!-- Bottom Apply Callout -->
            <div style="margin-top: 38px; padding: 28px; background: #fff8f0; border: 1px solid #fed7aa; border-radius: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 18px;">
                <div>
                    <h3 style="margin: 0 0 6px; font-size: 19px; color: var(--n);">Interested in this opportunity?</h3>
                    <p style="margin: 0; color: #64748b; font-size: 14px;">Submit your resume and details directly to our recruitment team.</p>
                </div>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="apply.php?id=<?= (int)$job['id'] ?>" class="btn" style="margin: 0;">Apply for this Job ➔</a>
                    <a href="jobs.php" class="btn alt" style="margin: 0;">Browse All Jobs</a>
                </div>
            </div>
        </div>

        <!-- Related Openings -->
        <?php if (!empty($relatedJobs)): ?>
            <div style="margin-top: 50px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">
                    <h2 style="color: var(--n); font-size: 24px; margin: 0;">Other Open Positions</h2>
                    <a href="jobs.php" style="color: var(--o); font-size: 14px; font-weight: 600; text-decoration: none;">View All Openings ➔</a>
                </div>
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <?php foreach ($relatedJobs as $rj): ?>
                        <div class="job" style="margin-bottom: 0;">
                            <div>
                                <h3 style="margin: 0 0 8px; font-size: 18px;">
                                    <a href="job-detail.php?id=<?= (int)$rj['id'] ?>" style="color: var(--n); text-decoration: none;">
                                        <?= e($rj['title']) ?>
                                    </a>
                                </h3>
                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                    <?php if (!empty($rj['category'])): ?>
                                        <span class="tag" style="background:#e0f2fe; color:#0369a1;"><?= e($rj['category']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($rj['location'])): ?>
                                        <span class="tag">📍 <?= e($rj['location']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($rj['job_type'])): ?>
                                        <span class="tag">⏱️ <?= e($rj['job_type']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($rj['experience'])): ?>
                                        <span class="tag">💼 <?= e($rj['experience']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="job-actions">
                                <a class="btn sm alt" href="job-detail.php?id=<?= (int)$rj['id'] ?>">View Details</a>
                                <a class="btn sm" href="apply.php?id=<?= (int)$rj['id'] ?>">Apply Now ➔</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
