<?php
require_once '../config/config.php';

$page_title = '홈';
$meta_description = '60세 이상 시니어를 위한 AI 교육 전문 아카데미. 스마트폰으로 시작하는 쉬운 AI 교육.';

// 인기 강좌 가져오기
$pdo = getDBConnection();
$stmt = $pdo->query("
    SELECT c.*, cat.name as category_name
    FROM courses c
    LEFT JOIN categories cat ON c.category_id = cat.id
    WHERE c.status = 'active'
    ORDER BY c.rating DESC, c.current_students DESC
    LIMIT 4
");
$popularCourses = $stmt->fetchAll();

// 통계 데이터
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$totalStudents = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT AVG(rating) FROM courses WHERE status = 'active'");
$avgRating = round($stmt->fetchColumn(), 1);

include '../templates/header.php';
?>

<!-- 히어로 섹션 -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="badge badge-warning" style="font-size: 1rem; margin-bottom: 1.5rem;">
                ✨ 시니어 AI 교육 1위
            </div>

            <h1 style="font-size: 3.5rem; margin-bottom: 1.5rem;">
                60세부터 시작하는<br>
                <span style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    AI 기초 교육
                </span>
            </h1>

            <p style="font-size: 1.5rem; max-width: 700px; margin: 0 auto 2.5rem;">
                복잡한 컴퓨터 지식 없이 스마트폰만으로<br>
                누구나 쉽게 배우는 인공지능
            </p>

            <div class="flex justify-center gap-lg" style="flex-wrap: wrap;">
                <a href="/public/courses.php" class="btn btn-primary btn-large">
                    강좌 둘러보기 →
                </a>
                <a href="tel:1588-1234" class="btn btn-outline btn-large" style="background: white;">
                    📞 무료 상담 신청
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 통계 섹션 -->
<section class="section" style="background: var(--gray-50); padding: 3rem 0;">
    <div class="container">
        <div class="grid grid-cols-4">
            <div class="text-center" data-animate>
                <div style="font-size: 3rem; font-weight: 800; color: var(--primary); margin-bottom: 0.5rem;">
                    5,000+
                </div>
                <div style="font-size: 1.25rem; color: var(--gray-600);">
                    누적 수강생
                </div>
            </div>

            <div class="text-center" data-animate style="animation-delay: 0.1s;">
                <div style="font-size: 3rem; font-weight: 800; color: var(--primary); margin-bottom: 0.5rem;">
                    <?php echo $avgRating; ?>/5.0
                </div>
                <div style="font-size: 1.25rem; color: var(--gray-600);">
                    수강생 만족도
                </div>
            </div>

            <div class="text-center" data-animate style="animation-delay: 0.2s;">
                <div style="font-size: 3rem; font-weight: 800; color: var(--primary); margin-bottom: 0.5rem;">
                    10년
                </div>
                <div style="font-size: 1.25rem; color: var(--gray-600);">
                    시니어 교육 경력
                </div>
            </div>

            <div class="text-center" data-animate style="animation-delay: 0.3s;">
                <div style="font-size: 3rem; font-weight: 800; color: var(--primary); margin-bottom: 0.5rem;">
                    87%
                </div>
                <div style="font-size: 1.25rem; color: var(--gray-600);">
                    재등록률
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 인기 강좌 -->
<section class="section">
    <div class="container">
        <h2 class="section-title">인기 강좌</h2>
        <p class="section-subtitle">
            많은 분들이 선택한 베스트 강좌를 만나보세요
        </p>

        <div class="grid grid-cols-4">
            <?php foreach ($popularCourses as $course): ?>
                <div class="card" data-animate>
                    <?php if ($course['sale']): ?>
                        <div class="badge badge-error" style="position: absolute; top: 1.5rem; right: 1.5rem; z-index: 10;">
                            <?php echo getDiscountPercent($course['original_price'], $course['price']); ?>% 할인
                        </div>
                    <?php endif; ?>

                    <img src="<?php echo $course['image_url'] ?: ASSETS_PATH . '/images/default-course.jpg'; ?>"
                         alt="<?php echo clean($course['name']); ?>"
                         class="card-image">

                    <div class="badge badge-primary" style="margin-bottom: 0.75rem;">
                        <?php echo clean($course['category_name']); ?>
                    </div>

                    <h3 class="card-title">
                        <a href="/public/course-detail.php?id=<?php echo $course['id']; ?>" style="color: inherit;">
                            <?php echo clean($course['name']); ?>
                        </a>
                    </h3>

                    <p class="card-description">
                        <?php echo clean(mb_substr($course['description'], 0, 60)) . '...'; ?>
                    </p>

                    <div class="flex items-center gap-sm" style="margin-bottom: 1rem;">
                        <?php echo renderStars($course['rating']); ?>
                        <span style="color: var(--gray-600); font-size: 1rem;">
                            (<?php echo $course['review_count']; ?>)
                        </span>
                    </div>

                    <div class="flex items-center justify-between" style="margin-bottom: 1.5rem;">
                        <div>
                            <?php if ($course['sale'] && $course['original_price']): ?>
                                <div style="text-decoration: line-through; color: var(--gray-400); font-size: 1rem;">
                                    <?php echo formatPrice($course['original_price']); ?>
                                </div>
                            <?php endif; ?>
                            <div style="font-size: 1.75rem; font-weight: 800; color: var(--primary);">
                                <?php echo formatPrice($course['price']); ?>
                            </div>
                        </div>
                        <div style="color: var(--gray-600);">
                            👥 <?php echo $course['current_students']; ?>명
                        </div>
                    </div>

                    <a href="/public/course-detail.php?id=<?php echo $course['id']; ?>" class="btn btn-primary" style="width: 100%;">
                        자세히 보기
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center" style="margin-top: 3rem;">
            <a href="/public/courses.php" class="btn btn-outline btn-large">
                모든 강좌 보기 →
            </a>
        </div>
    </div>
</section>

<!-- 왜 선택해야 하나요? -->
<section class="section" style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);">
    <div class="container">
        <h2 class="section-title">왜 시니어 AI 아카데미인가요?</h2>

        <div class="grid grid-cols-3">
            <div class="card" data-animate>
                <div style="font-size: 3rem; margin-bottom: 1rem;">👨‍🏫</div>
                <h3>시니어 전문 강사</h3>
                <ul style="list-style: none; padding: 0; color: var(--gray-600); line-height: 2;">
                    <li>✓ 10년 이상 시니어 교육 경력</li>
                    <li>✓ 눈높이에 맞춘 쉬운 설명</li>
                    <li>✓ 천천히, 반복해서 가르침</li>
                    <li>✓ 1:1 질문 시간 제공</li>
                </ul>
            </div>

            <div class="card" data-animate style="animation-delay: 0.1s;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📱</div>
                <h3>스마트폰 중심 수업</h3>
                <ul style="list-style: none; padding: 0; color: var(--gray-600); line-height: 2;">
                    <li>✓ 컴퓨터 없이 스마트폰만 있으면 OK</li>
                    <li>✓ 큰 화면으로 함께 실습</li>
                    <li>✓ 앱 설치부터 꼼꼼히 지원</li>
                    <li>✓ 집에서도 복습 가능</li>
                </ul>
            </div>

            <div class="card" data-animate style="animation-delay: 0.2s;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎁</div>
                <h3>풍성한 혜택</h3>
                <ul style="list-style: none; padding: 0; color: var(--gray-600); line-height: 2;">
                    <li>✓ 큰 글씨 교재 무료 제공</li>
                    <li>✓ 수업 녹화 영상 제공</li>
                    <li>✓ 개인별 맞춤 상담</li>
                    <li>✓ 수강 후 평생 질문 가능</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 수강생 후기 -->
<section class="section">
    <div class="container">
        <h2 class="section-title">수강생 후기</h2>
        <p class="section-subtitle">
            실제 수강생들의 생생한 이야기를 들어보세요
        </p>

        <div class="grid grid-cols-3">
            <div class="card" data-animate>
                <div class="flex items-center gap-md" style="margin-bottom: 1rem;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white;">
                        김
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 1.125rem;">김순자 (67세)</div>
                        <div style="color: var(--gray-600);">AI 첫걸음 수강</div>
                    </div>
                </div>
                <?php echo renderStars(5); ?>
                <p style="margin-top: 1rem; color: var(--gray-700); line-height: 1.8;">
                    "처음엔 걱정했는데 선생님이 너무 친절하게 가르쳐주셔서
                    이제는 ChatGPT로 손자 편지도 쓰고, 요리 레시피도 찾아요!"
                </p>
            </div>

            <div class="card" data-animate style="animation-delay: 0.1s;">
                <div class="flex items-center gap-md" style="margin-bottom: 1rem;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, var(--secondary) 0%, var(--accent) 100%); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white;">
                        이
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 1.125rem;">이철수 (72세)</div>
                        <div style="color: var(--gray-600);">AI 사진 편집 수강</div>
                    </div>
                </div>
                <?php echo renderStars(5); ?>
                <p style="margin-top: 1rem; color: var(--gray-700); line-height: 1.8;">
                    "옛날 흑백 사진을 컬러로 복원했어요.
                    돌아가신 부모님 사진이 생생하게 살아나서 눈물이 났습니다."
                </p>
            </div>

            <div class="card" data-animate style="animation-delay: 0.2s;">
                <div class="flex items-center gap-md" style="margin-bottom: 1rem;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white;">
                        박
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 1.125rem;">박영희 (65세)</div>
                        <div style="color: var(--gray-600);">음성비서 활용 수강</div>
                    </div>
                </div>
                <?php echo renderStars(5); ?>
                <p style="margin-top: 1rem; color: var(--gray-700); line-height: 1.8;">
                    "이제 말로 전화 걸고, 메시지 보내요.
                    눈이 불편해도 AI 비서가 다 해줘서 정말 편해요!"
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA 섹션 -->
<section class="section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white;">
    <div class="container text-center">
        <h2 style="color: white; font-size: 3rem; margin-bottom: 1.5rem;">
            지금 바로 시작하세요!
        </h2>
        <p style="font-size: 1.5rem; margin-bottom: 2.5rem; opacity: 0.95;">
            무료 상담으로 나에게 맞는 강좌를 찾아보세요
        </p>
        <div class="flex justify-center gap-lg" style="flex-wrap: wrap;">
            <a href="tel:1588-1234" class="btn btn-large" style="background: white; color: var(--primary);">
                📞 전화 상담: 1588-1234
            </a>
            <a href="/public/courses.php" class="btn btn-outline btn-large" style="border-color: white; color: white;">
                강좌 둘러보기 →
            </a>
        </div>
    </div>
</section>

<?php include '../templates/footer.php'; ?>
