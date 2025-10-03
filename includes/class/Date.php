<?php

class Date
{
    protected $date;

    public function __construct($date = 'now')
    {
        $this->date = new DateTime($date);
    }

    /**
     *  Add days to date
     */
    public function addDays($days)
    {
        $this->date->modify("+{$days} days");
        return $this;
    }

    /**
     *  Subtract days from date
     */
    public function subtractDays($days)
    {
        $this->date->modify("-{$days} days");
        return $this;
    }

    /**
     *  Get add months to date
     */
    public function addMonths($months)
    {
        $this->date->modify("+{$months} months");
        return $this;
    }

    /**
     *  Get added minutes to date
     */
    public function addMinutes($minutes)
    {
        $this->date->modify("+{$minutes} minutes");
        return $this;
    }

    /**
     *  Get added hours to date
     */
    public function addHours($hours)
    {
        $this->date->modify("+{$hours} hours");
        return $this;
    }

    /**
     *  Subtract months from date
     */
    public function subtractMonths($months)
    {
        $this->date->modify("-{$months} months");
        return $this;
    }

    /**
     *  Add years to date
     */
    public function addYears($years)
    {
        $this->date->modify("+{$years} years");
        return $this;
    }

    /**
     *  Subtract years from a date
     */
    public function subtractYears($years)
    {
        $this->date->modify("-{$years} years");
        return $this;
    }

    
    /**
     * Subtract minutes to date
     */
    public function subMinutes($minutes)
    {
        $this->date->modify("-{$minutes} minutes");
        return $this;
    }

    /**
     *  Subtract hours to date
     */
    public function subHours($hours)
    {
        $this->date->modify("-{$hours} hours");
        return $this;
    }


    /**
     *  Get the current date
     */
    public function getCurrentDate(string $format = 'Y-m-d')
    {
        return (new DateTime())->format($format);
    }

    /**
     *   Get current year
     */
    public function getCurrentYear()
    {
        return (new DateTime())->format('Y');
    }

    /**
     *  Get the current month
     */
    public function getCurrentMonth()
    {
        return (new DateTime())->format('m');
    }

    /**
     * format date
     */
    public function format($format = 'Y-m-d')
    {
        return $this->date->format($format);
    }

    public function __toString()
    {
        return $this->format();
    }

    //  Get the difference between two dates
    public function getDifference(string $date)
    {
        $dateObject = new DateTime($date);
        return $this->date->diff($dateObject);
    }

    //  Add the difference between two dates to the current date
    public function addDifference($date)
    {
        $difference = $this->getDifference($date);
        $this->date->add($difference);
        return $this;
    }

     /**
      * Get the difference in days between two dates
      */
     public function diffInDays($date)
     {
         $difference = $this->getDifference($date);
         return $difference->days;
     }
 
     /**
      * Get the difference in months between two dates
      */
     public function diffInMonths($date)
     {
         $difference = $this->getDifference($date);
         return $difference->y * 12 + $difference->m;
     }
 
     /**
      * Get the difference in years between two dates
      */
     public function diffInYears($date)
     {
         $difference = $this->getDifference($date);
         return $difference->y;
     }
}



