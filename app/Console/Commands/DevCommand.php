<?php

namespace App\Console\Commands;


use App\Models\Tag;
use App\Jobs\SomeJob;
use App\Models\Avatar;
use App\Models\Client;
use App\Models\Review;
use App\Models\Worker;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Position;
use App\Models\Department;
use Illuminate\Console\Command;
use Doctrine\Inflector\Rules\Word;
use App\Http\Filters\Var1\WorkerFilter;

class DevCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'develop';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Some develop';

    /**
     * Execute the console command.
     */
    public function handle()
    {
   
    
//    SomeJob::dispatch()->onQueue('some_queue');
   
    
    return 0;
    }
   
    
}
