class Country extends Model
{
    use HasFactory;

    protected $fillable = ['country_name', 'region_id'];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}
