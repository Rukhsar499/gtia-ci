<?= view('header'); ?>

<style>
   .date {
      height: 80px;
      width: 80px;
   }
</style>

<!-- Breadcrumb -->
<div class="breadcrumb-area" data-bgimage="assets/images/bg/breadcrumb-bg-01.jpg" data-black-overlay="4">
   <div class="container">
      <div class="in-breadcrumb">
         <div class="row">
            <div class="col">
               <h1>OUR BLOG</h1>
               <!-- breadcrumb-list start -->
               <ul class="breadcrumb-list">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item active">Blog</li>
               </ul>
               <!-- breadcrumb-list end -->
            </div>
         </div>
      </div>
   </div>
</div>
<!--// Breadcrumb -->

<section class="our-blog-area section-ptb">
   <div class="container">
      <div class="section-title-two">

         <h3>OUR RECENT BLOG</h3>
      </div>
      <div class="row">

         <?php if (isset($blogs) && count($blogs) > 0): ?>
            <?php foreach ($blogs as $bvalue):

               $dateString = (!empty($bvalue['posted_on'])) ? date('Y-m-d', strtotime($bvalue['posted_on'])) : '';
               $timestamp = strtotime($dateString);
               $blogDay = date("d", $timestamp);
               $blogMonthName = date("F", $timestamp);

               $blogImage = "http://localhost/backend/resource/assets/images/blogs/" . $bvalue['blog_logo']
                  ?>

               <div class="col-lg-4 col-md-6 col-12 ss">
                  <div class="single-our-blog mt--30">
                     <div class="post-card">
                        <div class="our-blog-image">
                           <img class="img-fluid" src="<?= $blogImage; ?>" alt="<?= $bvalue['blog_logo_alt'] ?? ''; ?>" />
                        </div>
                        <div class="our-blog-contnet">
                           <h5><a
                                 href="<?= base_url('blog/' . $bvalue['blog_url_title']); ?>"><?= $bvalue['blog_title']; ?></a>
                           </h5>
                           <div class="post_meta">
                              <ul>
                                 <li>By: <a href="#">Admin</a></li>

                                 <li><?= $blogDay; ?>       <?= $blogMonthName; ?></li>

                              </ul>
                           </div>
                           <p>
                              <?= implode(' ', array_slice(explode(' ', strip_tags($bvalue['short_description_for_list'])), 0, 30)) ?>...
                           </p>
                           <div class="button-block">
                              <a href="<?= base_url('blog/' . $bvalue['blog_url_title']); ?>" class="bb-c">
                                 <div class="category">Read More</div>
                                 <!-- <h1 class="title"><?= $bvalue['blog_title']; ?></h1> -->
                              </a>

                           </div>
                        </div>
                     </div>
                  </div>
               </div>

            <?php endforeach; ?>
         <?php else: ?>
            <p style="text-align: center;">No Record!</p>
         <?php endif; ?>

      </div>
   </div>
</section>

<?= view('footer'); ?>