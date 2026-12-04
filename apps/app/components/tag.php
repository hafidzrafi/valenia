<?php
$status_tag = $status_tag ?? ''; // 'positive', 'negative', or 'disabled'
$label_tag = $label_tag ?? 'Label'; // Text

$bgColor = match ($status_tag) {
    'positive' => 'bg-emerald-500',
    'negative' => 'bg-amber-500',
    'closed' => 'bg-red-400',
    default => 'bg-gray-400' // default if disabled
};
?>

<div 
  class="w-[90px] h-[31px] relative overflow-hidden rounded-full <?php echo $bgColor; ?> max-lg:flex max-lg:justify-center max-lg:items-center max-lg:w-auto max-lg:min-w-[64px] max-lg:max-w-full max-lg:h-[26px] max-lg:px-3"
  style="box-shadow: 0px 1px 2px 0 rgba(0,0,0,0.25);"
>
  <p class="w-[162px] h-4 absolute left-[-36px] top-[7px] text-xs max-lg:text-[0.50rem] font-medium text-center text-white max-lg:static max-lg:w-auto max-lg:h-auto max-lg:leading-none max-lg:whitespace-nowrap">
    <?php echo htmlspecialchars($label_tag); ?>
  </p>
</div>  
